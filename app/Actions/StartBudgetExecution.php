<?php

namespace App\Actions;

use App\Enums\BudgetPhase;
use App\Models\Budget;
use App\Models\BudgetLine;
use App\Models\PlannedPurchase;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class StartBudgetExecution
{
    public function handle(Budget $budget): void
    {
        if (! $budget->isDraft()) {
            throw new AuthorizationException('Only draft budgets can start execution.');
        }

        DB::transaction(function () use ($budget): void {
            $budget->load('budgetLines');

            foreach ($budget->budgetLines as $category) {
                $category->update([
                    'initial_plan_minor_units' => $category->planned_amount_minor_units,
                    'execution_minor_units' => 0,
                ]);
            }

            $this->joinPurchaseCategories($budget);

            $budget->update([
                'phase' => BudgetPhase::Execution,
            ]);
        });
    }

    /**
     * A waiting Planned Purchase joins its Category to the Budget when that Budget
     * goes into execution (ADR-0118), with plan 0. An archived Category gets no line.
     */
    private function joinPurchaseCategories(Budget $budget): void
    {
        $categoryIds = PlannedPurchase::query()
            ->where('user_id', $budget->user_id)
            ->where('year', $budget->year)
            ->whereHas('category', fn ($category) => $category->whereNull('archived_at'))
            ->whereNotIn('category_id', $budget->budgetLines->pluck('category_id'))
            ->distinct()
            ->pluck('category_id');

        $now = now();

        BudgetLine::query()->insertOrIgnore($categoryIds->map(fn (int $categoryId): array => [
            'budget_id' => $budget->id,
            'category_id' => $categoryId,
            'planned_amount_minor_units' => 0,
            'initial_plan_minor_units' => 0,
            'execution_minor_units' => 0,
            'archived_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all());
    }
}
