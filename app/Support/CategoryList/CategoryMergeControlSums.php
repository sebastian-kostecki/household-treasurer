<?php

namespace App\Support\CategoryList;

use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * What a Category merge must leave as it was (ADR-0078): `MergeCategories`
 * reads the sums before the first write and after the last one, and a
 * difference rolls the merge back.
 */
final class CategoryMergeControlSums
{
    /**
     * Initial Plan, Current Plan, Execution and the number of operations per
     * Budget, the approved and current amounts per Month Plan, and the purchase
     * parts and the number and amount of the Planned Purchases of the User.
     *
     * @return array<string, array<int, array<string, int>>>
     */
    public static function of(int $userId): array
    {
        $budgets = [];

        $lines = DB::table('budget_lines')
            ->join('budgets', 'budgets.id', '=', 'budget_lines.budget_id')
            ->where('budgets.user_id', $userId)
            ->groupBy('budget_lines.budget_id')
            ->selectRaw('budget_lines.budget_id as budget_id, SUM(initial_plan_minor_units) as initial_plan, SUM(planned_amount_minor_units) as planned, SUM(execution_minor_units) as execution')
            ->get();

        foreach ($lines as $row) {
            $budgets[(int) $row->budget_id] = [
                'initial_plan' => (int) $row->initial_plan,
                'planned' => (int) $row->planned,
                'execution' => (int) $row->execution,
                'operations' => 0,
            ];
        }

        $operations = DB::table('financial_operations')
            ->where('user_id', $userId)
            ->groupBy('budget_id')
            ->selectRaw('budget_id, COUNT(*) as operations_total')
            ->get();

        foreach ($operations as $row) {
            $budgets[(int) $row->budget_id]['operations'] = (int) $row->operations_total;
        }

        $plans = [];

        $items = DB::table('month_plan_items')
            ->join('month_plans', 'month_plans.id', '=', 'month_plan_items.month_plan_id')
            ->join('budgets', 'budgets.id', '=', 'month_plans.budget_id')
            ->where('budgets.user_id', $userId)
            ->groupBy('month_plans.id')
            ->selectRaw('month_plans.id as plan_id, SUM(approved_amount_minor_units) as approved, SUM(current_amount_minor_units) as current_total')
            ->get();

        foreach ($items as $row) {
            $plans[(int) $row->plan_id] = ['approved' => (int) $row->approved, 'current' => (int) $row->current_total];
        }

        ksort($budgets);
        ksort($plans);

        return ['budgets' => $budgets, 'month_plans' => $plans, 'purchases' => [$userId => self::purchaseSums($userId)]];
    }

    /**
     * @return array{parts: int, count: int, amount: int}
     */
    private static function purchaseSums(int $userId): array
    {
        $parts = DB::table('month_plan_items')
            ->join('month_plans', 'month_plans.id', '=', 'month_plan_items.month_plan_id')
            ->join('budgets', 'budgets.id', '=', 'month_plans.budget_id')
            ->where('budgets.user_id', $userId)
            ->sum('purchase_part_minor_units');

        $purchases = DB::table('planned_purchases')->where('user_id', $userId);

        return [
            'parts' => (int) $parts,
            'count' => $purchases->count(),
            'amount' => (int) $purchases->sum('amount_minor_units'),
        ];
    }

    /**
     * @param  array<string, array<int, array<string, int>>>  $before
     * @param  array<string, array<int, array<string, int>>>  $after
     */
    public static function assertUnchanged(array $before, array $after): void
    {
        foreach ($before as $section => $rows) {
            foreach ($rows + ($after[$section] ?? []) as $id => $unused) {
                if (($rows[$id] ?? null) !== ($after[$section][$id] ?? null)) {
                    throw new LogicException(sprintf(
                        'The merge changed the control sum %s.%d: before %s, after %s.',
                        $section,
                        $id,
                        json_encode($rows[$id] ?? null, JSON_THROW_ON_ERROR),
                        json_encode($after[$section][$id] ?? null, JSON_THROW_ON_ERROR),
                    ));
                }
            }
        }
    }
}
