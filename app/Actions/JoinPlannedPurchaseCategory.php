<?php

namespace App\Actions;

use App\Models\Category;
use App\Models\PlannedPurchase;
use App\Models\User;
use App\Support\BudgetForYear;
use App\Support\BudgetLineResolver;

/**
 * Gives the Category of a Planned Purchase its line in the Budget in execution
 * of the purchase year (ADR-0118, "Category"). A draft or missing Budget is left
 * to the start of execution, and an archived Category or line never joins.
 */
class JoinPlannedPurchaseCategory
{
    public function __construct(
        private readonly JoinBudgetAtFirstUse $join,
        private readonly BudgetLineResolver $resolver,
    ) {}

    public function handle(User $user, PlannedPurchase $purchase): void
    {
        $budget = BudgetForYear::find($user, $purchase->year);

        if ($budget === null || ! $budget->isExecution()) {
            return;
        }

        $category = Category::query()->where('user_id', $user->id)->find($purchase->category_id);

        if (! $category instanceof Category || $category->isArchived()) {
            return;
        }

        if ($this->resolver->forBudget($budget, $category->id) !== null) {
            return;
        }

        $this->join->handle($budget, $category);
    }
}
