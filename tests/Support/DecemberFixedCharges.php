<?php

namespace Tests\Support;

use App\Enums\FinancialOperationType;
use App\Models\Budget;
use App\Models\BudgetLine;
use App\Models\FinancialOperation;
use App\Models\MonthPlan;
use App\Models\MonthPlanItem;
use App\Models\User;

/**
 * December 2026 of PRD v4 US-01 and ADR-0114: eight Fixed Charges in an approved plan, with
 * Kredyt and Czesne paid. The month's To Pay is 1 337,87.
 */
final class DecemberFixedCharges
{
    /**
     * Name => [plan, paid].
     */
    private const array CHARGES = [
        'Kredyt' => [155_966, 155_966],
        'Czesne' => [36_720, 36_720],
        'Czynsz' => [92_307, 0],
        'Ubezpieczenia na życie' => [13_514, 0],
        'Zajęcia pozalekcyjne' => [13_370, 0],
        'Telefony' => [7_000, 0],
        'Internet' => [6_097, 0],
        'Streaming' => [1_499, 0],
    ];

    /**
     * @return array{0: User, 1: Budget, 2: array<string, BudgetLine>, 3: MonthPlan} the lines by Category name
     */
    public static function create(): array
    {
        $user = User::factory()->create();
        $budget = Budget::factory()->for($user)->execution()->create(['year' => 2026]);
        $plan = MonthPlan::factory()->for($budget)->create(['month' => 12]);
        $lines = [];

        foreach (self::CHARGES as $name => [$planned, $paid]) {
            $line = BudgetLine::factory()->for($budget)->fixedCharge()->create([
                'name' => $name, 'sort_order' => 10 * (count($lines) + 1), 'planned_amount_minor_units' => 12 * $planned,
            ]);
            self::plan($plan, $line, $planned);

            if ($paid !== 0) {
                self::pay($user, $budget, $line, '2026-12-02', $paid);
            }

            $lines[$name] = $line;
        }

        return [$user, $budget, $lines, $plan];
    }

    public static function plan(MonthPlan $plan, BudgetLine $line, int $amount): void
    {
        MonthPlanItem::query()->create([
            'month_plan_id' => $plan->id,
            'budget_line_id' => $line->id,
            'approved_amount_minor_units' => $amount,
            'current_amount_minor_units' => $amount,
        ]);
    }

    public static function pay(User $user, Budget $budget, BudgetLine $line, string $date, int $amount): void
    {
        FinancialOperation::factory()->for($user)->for($budget)->create([
            'type' => FinancialOperationType::Expense,
            'budget_line_id' => $line->id,
            'operation_date' => $date,
            'amount_minor_units' => $amount,
        ]);
    }
}
