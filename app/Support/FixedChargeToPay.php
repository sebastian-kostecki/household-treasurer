<?php

namespace App\Support;

/**
 * To Pay of a Fixed Charge in one month, in minor units (ADR-0114). `$plan` is the plan of the
 * month and `$paid` the net amount paid in it, refunds netted. A shortfall of at most 10% of the
 * plan counts as paid, exactly 10% included, and a net refund counts as nothing paid.
 *
 * Server-only, no TS copy.
 */
final class FixedChargeToPay
{
    public static function toPayMinorUnits(int $plan, int $paid): int
    {
        return 10 * ($plan - $paid) > $plan ? $plan - max(0, $paid) : 0;
    }

    /**
     * Nothing left to pay and something paid: plan 0 without a payment is neither.
     */
    public static function isPaid(int $plan, int $paid): bool
    {
        return self::toPayMinorUnits($plan, $paid) === 0 && $paid > 0;
    }
}
