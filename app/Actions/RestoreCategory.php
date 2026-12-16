<?php

namespace App\Actions;

use App\Enums\BudgetPhase;
use App\Models\Budget;
use App\Models\BudgetLine;
use App\Models\Category;
use App\Support\AppDay;
use Illuminate\Support\Facades\DB;

/**
 * Restores a list Category (ADR-0063, "Global archive"): back in the choice, the
 * Budget Line of the Budget in execution of the current calendar year is
 * active again, and the drafts that lack it get a line with plan 0. So does every
 * Budget in execution whose year holds a Planned Purchase of it (ADR-0118).
 */
class RestoreCategory
{
    public function __construct(private readonly JoinDraftBudgets $joinDraftBudgets) {}

    public function handle(Category $category): void
    {
        DB::transaction(function () use ($category): void {
            $category->update(['archived_at' => null]);

            BudgetLine::query()
                ->where('category_id', $category->id)
                ->whereIn('budget_id', $category->user->budgets()
                    ->where('phase', BudgetPhase::Execution)
                    ->where('year', AppDay::today()->year)
                    ->select('id'))
                ->update(['archived_at' => null]);

            $this->joinDraftBudgets->handle($category);
            $this->joinBudgetsWithPurchases($category);
        });
    }

    private function joinBudgetsWithPurchases(Category $category): void
    {
        $budgetIds = Budget::query()
            ->where('user_id', $category->user_id)
            ->where('phase', BudgetPhase::Execution)
            ->whereIn('year', $category->plannedPurchases()->select('year'))
            ->whereDoesntHave('budgetLines', fn ($lines) => $lines->where('category_id', $category->id))
            ->pluck('id');

        $now = now();

        BudgetLine::query()->insertOrIgnore($budgetIds->map(fn (int $budgetId): array => [
            'budget_id' => $budgetId,
            'category_id' => $category->id,
            'planned_amount_minor_units' => 0,
            'initial_plan_minor_units' => 0,
            'execution_minor_units' => 0,
            'archived_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all());
    }
}
