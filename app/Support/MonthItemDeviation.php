<?php

namespace App\Support;

use App\Enums\CategoryType;
use App\Enums\Rhythm;

/**
 * Deviation of a month item from its plan (context/foundation/glossary.md: To Spend, "item over plan").
 * The reading follows the Rhythm of the item's Category in the month (ADR-0066).
 *
 * Copy in resources/js/lib/month-item-deviation.ts, used for the live preview
 * while a month plan proposal is edited. Change both together.
 */
class MonthItemDeviation
{
    /**
     * Actual minus plan, or null when a Fixed Charge or income has no positive amount yet
     * (it is still waiting to be paid or received). For an Irregular expense the deviation is the
     * surplus of the bill over the Collected plus the rate, never null (ADR-0066);
     * `$collectedAtStart` is the Collected on the first day of the month.
     */
    public static function deviationMinorUnits(
        CategoryType $type,
        ?Rhythm $rhythm,
        int $plan,
        int $actual,
        bool $hasPositiveAmount,
        int $collectedAtStart = 0,
    ): ?int {
        if ($type === CategoryType::Expense && $rhythm === Rhythm::Irregular) {
            return CollectedCalculator::surplusMinorUnits($collectedAtStart, $plan, $actual);
        }

        if (self::hasSettlementRhythm($type, $rhythm) && ! $hasPositiveAmount) {
            return null;
        }

        return $actual - $plan;
    }

    /**
     * A Fixed Charge is paid when it has no To Pay left and something was paid (ADR-0114); an income
     * is received once it has a positive amount in the month. Running, Even Annual and Irregular
     * expenses are never settled. Server-only: the live preview does not show it.
     */
    public static function isSettled(CategoryType $type, ?Rhythm $rhythm, int $plan, int $actual, bool $hasPositiveAmount): bool
    {
        if ($rhythm === Rhythm::FixedCharge) {
            return FixedChargeToPay::isPaid($plan, $actual);
        }

        return $type === CategoryType::Income && $hasPositiveAmount;
    }

    /**
     * An expense is over plan when its actual exceeds the plan, also at plan 0. An Even Annual
     * expense is over plan when the Execution of the year exceeds its Current Plan; an Irregular
     * expense when the bill exceeds the Collected plus the rate (ADR-0066).
     */
    public static function isOverPlan(
        CategoryType $type,
        ?Rhythm $rhythm,
        int $plan,
        int $actual,
        int $yearExecution,
        int $currentPlan,
        int $collectedAtStart = 0,
    ): bool {
        if ($type !== CategoryType::Expense) {
            return false;
        }

        if ($rhythm === Rhythm::EvenAnnual) {
            return $yearExecution > $currentPlan;
        }

        if ($rhythm === Rhythm::Irregular) {
            return CollectedCalculator::surplusMinorUnits($collectedAtStart, $plan, $actual) > 0;
        }

        return $actual > $plan;
    }

    private static function hasSettlementRhythm(CategoryType $type, ?Rhythm $rhythm): bool
    {
        return $type === CategoryType::Income || $rhythm === Rhythm::FixedCharge;
    }
}
