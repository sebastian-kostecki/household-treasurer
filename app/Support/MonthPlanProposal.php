<?php

namespace App\Support;

use App\Enums\BudgetPhase;
use App\Enums\Rhythm;
use App\Models\Budget;
use App\Models\BudgetLine;
use App\Models\MonthPlan;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * The Month Plan of each month of a Budget: approved, a proposal or none.
 *
 * A proposal's Set-aside is the User's Default Set-aside Percent of the planned income of that
 * proposal, rounded down to a whole zloty; only without a percent is the positive Set-aside of the
 * source month copied (ADR-0082, which narrows ADR-0033). The percent is read once, from the
 * Budget's owner (`User::budgets()` sets the owner by chaperone), never per month.
 */
class MonthPlanProposal
{
    /**
     * @var array<string, MonthPlanReading>
     */
    private array $memo = [];

    private readonly LastPaidAmounts $lastPaidAmounts;

    /**
     * @param  array<int, MonthPlan>  $plansByMonth
     * @param  Collection<int, BudgetLine>  $categories
     * @param  array<int, MonthPlan>|null  $previousPlansByMonth
     * @param  Collection<int, BudgetLine>|null  $previousCategories
     */
    private function __construct(
        private readonly Budget $budget,
        private readonly CarbonImmutable $today,
        private readonly array $plansByMonth,
        private readonly Collection $categories,
        private readonly ?Budget $previousBudget,
        private readonly ?array $previousPlansByMonth,
        private readonly ?Collection $previousCategories,
        private readonly CategoryRhythms $rhythms,
        private readonly ?int $defaultSetAsidePercent,
    ) {
        $this->lastPaidAmounts = new LastPaidAmounts($budget, $previousBudget);
    }

    /**
     * Loads the budget's approved plans, categories and the previous year's
     * execution budget (with its plans and categories) in a fixed number of queries.
     */
    public static function forBudget(Budget $budget, CarbonImmutable $today): self
    {
        $budget->load(['monthPlans.items', 'budgetLines']);

        $previousBudget = Budget::query()
            ->where('user_id', $budget->user_id)
            ->where('year', $budget->year - 1)
            ->where('phase', BudgetPhase::Execution)
            ->with(['monthPlans.items', 'budgetLines'])
            ->first();

        $categoryIds = $budget->budgetLines->pluck('category_id')
            ->merge($previousBudget?->budgetLines->pluck('category_id') ?? [])
            ->all();

        return new self(
            $budget,
            $today,
            $budget->monthPlans->keyBy('month')->all(),
            $budget->budgetLines->keyBy('id'),
            $previousBudget,
            $previousBudget?->monthPlans->keyBy('month')->all(),
            $previousBudget?->budgetLines->keyBy('id'),
            CategoryRhythms::forCategoryIds($categoryIds),
            $budget->user->default_set_aside_percent,
        );
    }

    public function budgetYear(): int
    {
        return $this->budget->year;
    }

    /**
     * The Rhythm of the line's list Category in the month of the viewed budget (ADR-0066).
     */
    public function rhythmIn(BudgetLine $line, int $month): ?Rhythm
    {
        return $this->rhythms->rhythmIn($line->category_id, $this->budget->year, $month);
    }

    /**
     * The Rhythm entries already loaded for the Categories of the budget and the previous one.
     */
    public function rhythms(): CategoryRhythms
    {
        return $this->rhythms;
    }

    public function reading(int $month): MonthPlanReading
    {
        return $this->planFor(false, $month);
    }

    /**
     * The state of each month for the month strip, January first. An approved
     * month before today is a summary.
     *
     * @return list<'summary'|'approved'|'proposal'|null>
     */
    public function monthStates(): array
    {
        $states = [];

        for ($month = 1; $month <= 12; $month++) {
            $state = $this->reading($month)->state;

            $states[] = match (true) {
                $state === 'approved' && $this->isPast($this->budget->year, $month) => 'summary',
                $state === 'approved' => 'approved',
                $state === 'proposal' => 'proposal',
                default => null,
            };
        }

        return $states;
    }

    /**
     * A month cannot be approved while the previous month of the same budget is still an
     * unapproved proposal (current or future). January has no previous month in the budget.
     */
    public function isBlockedByPreviousMonth(int $month): bool
    {
        return $month > 1 && $this->reading($month - 1)->state === 'proposal';
    }

    private function planFor(bool $inPreviousBudget, int $month): MonthPlanReading
    {
        $key = ($inPreviousBudget ? 'previous:' : 'current:').$month;

        return $this->memo[$key] ??= $this->computePlan($inPreviousBudget, $month);
    }

    private function computePlan(bool $inPreviousBudget, int $month): MonthPlanReading
    {
        $budget = $inPreviousBudget ? $this->previousBudget : $this->budget;
        $plans = $inPreviousBudget ? $this->previousPlansByMonth : $this->plansByMonth;
        $categories = $inPreviousBudget ? $this->previousCategories : $this->categories;

        if ($budget === null || $plans === null || $categories === null) {
            return new MonthPlanReading('none', null, [], 0);
        }

        $plan = $plans[$month] ?? null;

        if ($plan !== null) {
            $amounts = [];
            $approvedAmounts = [];

            foreach ($plan->items as $item) {
                $amounts[$item->budget_line_id] = $item->current_amount_minor_units;
                $approvedAmounts[$item->budget_line_id] = $item->approved_amount_minor_units;
            }

            return new MonthPlanReading('approved', $plan->approved_at, $amounts, $plan->current_set_aside_minor_units, $approvedAmounts, $plan->approved_set_aside_minor_units);
        }

        if ($this->isPast($budget->year, $month)) {
            return new MonthPlanReading('none', null, [], 0);
        }

        $source = $this->sourceFor($inPreviousBudget, $month);
        $firstDay = CarbonImmutable::create($budget->year, $month, 1)->startOfDay();
        $amounts = [];
        $sources = [];

        foreach ($categories as $category) {
            if ($category->archived_at !== null && AppDay::of($category->archived_at)->lessThan($firstDay)) {
                continue;
            }

            [$amounts[$category->id], $sources[$category->id]] = $this->proposedAmount($inPreviousBudget, $budget, $category, $month, $source);
        }

        if ($this->defaultSetAsidePercent !== null) {
            $income = DefaultSetAside::plannedIncome($categories, $amounts);

            return new MonthPlanReading(
                'proposal',
                null,
                $amounts,
                DefaultSetAside::amount($this->defaultSetAsidePercent, $income),
                setAsideDefault: ['percent' => $this->defaultSetAsidePercent, 'income_minor_units' => $income],
                proposalSources: $sources,
            );
        }

        return new MonthPlanReading(
            'proposal',
            null,
            $amounts,
            max(0, $source->setAsideMinorUnits ?? 0),
            proposalSources: $sources,
            // After a Draw the proposed 0 is not a copy of the source month (glossary, Set-aside).
            setAsideSource: $source === null || $source->setAsideMinorUnits < 0 ? null : $this->previousMonthSource($budget, $month, $source),
        );
    }

    private function isPast(int $year, int $month): bool
    {
        return [$year, $month] < [$this->today->year, $this->today->month];
    }

    private function sourceFor(bool $inPreviousBudget, int $month): ?MonthPlanReading
    {
        if ($month > 1) {
            $source = $this->planFor($inPreviousBudget, $month - 1);

            return $source->state === 'none' ? null : $source;
        }

        if ($inPreviousBudget || $this->previousBudget === null) {
            return null;
        }

        $source = $this->planFor(true, 12);

        return $source->state === 'none' ? null : $source;
    }

    /**
     * The proposed amount of a line and where it comes from.
     *
     * @return array{int, ProposalSource}
     */
    private function proposedAmount(bool $inPreviousBudget, Budget $budget, BudgetLine $category, int $month, ?MonthPlanReading $source): array
    {
        $rhythm = $this->rhythms->rhythmIn($category->category_id, $budget->year, $month);

        if ($rhythm === Rhythm::EvenAnnual || $rhythm === Rhythm::Irregular) {
            return $this->annualShare($category, $month);
        }

        if ($rhythm === Rhythm::FixedCharge) {
            $paidLineId = $month > 1 ? $category->id : $this->matchPreviousCategory($category)?->id;
            $lastPaid = $this->lastPaidAmounts->before($inPreviousBudget, $month, $paidLineId);

            if ($lastPaid !== null) {
                [$year, $paidMonth] = $this->monthBefore($budget, $month);

                return [$lastPaid, ProposalSource::lastPaid($year, $paidMonth, $lastPaid)];
            }
        }

        if ($source === null) {
            return $this->annualShare($category, $month);
        }

        $sourceLineId = $category->id;

        if ($month === 1) {
            $matched = $this->matchPreviousCategory($category);

            if ($matched === null) {
                return $this->annualShare($category, $month);
            }

            $sourceLineId = $matched->id;
        }

        $amount = $source->amounts[$sourceLineId] ?? null;

        if ($amount === null) {
            return [0, ProposalSource::notInPreviousMonth(...$this->monthBefore($budget, $month))];
        }

        return [$amount, $this->previousMonthSource($budget, $month, $source)];
    }

    /**
     * @return array{int, ProposalSource}
     */
    private function annualShare(BudgetLine $category, int $month): array
    {
        return [
            AnnualPlanShare::forMonth($category->planned_amount_minor_units, $month),
            ProposalSource::annualShare($category->planned_amount_minor_units, $month),
        ];
    }

    private function previousMonthSource(Budget $budget, int $month, MonthPlanReading $source): ProposalSource
    {
        [$year, $sourceMonth] = $this->monthBefore($budget, $month);

        return ProposalSource::previousMonth($year, $sourceMonth, $source->state === 'approved' ? 'approved' : 'proposal');
    }

    /**
     * The year and month before the month of the Budget: January looks at December of the year before.
     *
     * @return array{int, int}
     */
    private function monthBefore(Budget $budget, int $month): array
    {
        return $month > 1 ? [$budget->year, $month - 1] : [$budget->year - 1, 12];
    }

    /**
     * The line of the same list Category in the previous year's Budget (ADR-0063 about ADR-0033).
     */
    private function matchPreviousCategory(BudgetLine $category): ?BudgetLine
    {
        return ($this->previousCategories ?? collect())
            ->first(fn (BudgetLine $candidate): bool => $candidate->category_id === $category->category_id);
    }
}
