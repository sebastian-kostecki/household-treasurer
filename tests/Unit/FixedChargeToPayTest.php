<?php

use App\Support\FixedChargeToPay;

test('to pay and paid follow the cases of ADR-0114', function (int $plan, int $paid, int $toPay, bool $isPaid) {
    expect(FixedChargeToPay::toPayMinorUnits($plan, $paid))->toBe($toPay)
        ->and(FixedChargeToPay::isPaid($plan, $paid))->toBe($isPaid);
})->with([
    'nothing paid' => [10_000, 0, 10_000, false],
    'shortfall of exactly 10%' => [10_000, 9_000, 0, true],
    'shortfall of 10% and 1 grosz' => [10_000, 8_999, 1_001, false],
    'partly paid life insurance' => [13_514, 5_695, 7_819, false],
    'internet 3 grosze short' => [6_100, 6_097, 0, true],
    'net refund' => [10_000, -2_500, 10_000, false],
    'plan 0 without a payment' => [0, 0, 0, false],
    'plan 0 with a net refund' => [0, -2_500, 0, false],
    'plan 0 with a payment' => [0, 2_500, 0, true],
    'overpayment' => [10_000, 12_000, 0, true],
]);
