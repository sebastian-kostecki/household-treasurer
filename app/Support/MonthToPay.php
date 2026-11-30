<?php

namespace App\Support;

use App\Enums\Rhythm;
use App\Models\BudgetLine;

/**
 * The Fixed Charges of one month with their To Pay and the month's total (ADR-0114), read from
 * the month's To Spend reading without queries of its own. The Category of each line comes
 * loaded with the line.
 *
 * @phpstan-type ToPayItem array{
 *     line: BudgetLine,
 *     plan_minor_units: int,
 *     paid_minor_units: int,
 *     to_pay_minor_units: int,
 *     is_paid: bool,
 *     has_operations: bool,
 * }
 */
final class MonthToPay
{
    /**
     * @param  'proposal'|'approved'  $state
     * @param  list<ToPayItem>  $items
     */
    private function __construct(
        public readonly string $state,
        private readonly array $items,
    ) {}

    /**
     * Null when the month has no plan to read from.
     */
    public static function of(MonthToSpend $toSpend): ?self
    {
        $state = $toSpend->reading->state;

        if ($state === 'none') {
            return null;
        }

        $items = [];

        foreach ($toSpend->categories as $line) {
            if ($toSpend->rhythmOf($line) !== Rhythm::FixedCharge) {
                continue;
            }

            $amounts = $toSpend->rowAmounts($line);
            $plan = $amounts['plan_minor_units'];
            $paid = $amounts['actual_minor_units'];
            $toPay = FixedChargeToPay::toPayMinorUnits($plan, $paid);
            $isPaid = FixedChargeToPay::isPaid($plan, $paid);

            if ($toPay === 0 && ! $isPaid) {
                continue;
            }

            $items[] = [
                'line' => $line,
                'plan_minor_units' => $plan,
                'paid_minor_units' => $paid,
                'to_pay_minor_units' => $toPay,
                'is_paid' => $isPaid,
                'has_operations' => $toSpend->actuals->hasOperations($line->id),
            ];
        }

        return new self($state, $items);
    }

    /**
     * The Fixed Charges that have a state, in the order of the month's rows.
     *
     * @return list<ToPayItem>
     */
    public function items(): array
    {
        return $this->items;
    }

    public function totalMinorUnits(): int
    {
        return array_sum(array_column($this->items, 'to_pay_minor_units'));
    }
}
