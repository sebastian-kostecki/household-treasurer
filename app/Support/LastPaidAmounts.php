<?php

namespace App\Support;

use App\Models\Budget;

/**
 * What was last paid on a line, for the "Fixed Charge Proposal" (ADR-0066). Reads the actuals of
 * each Budget once, whatever the number of months and lines asked.
 */
final class LastPaidAmounts
{
    /**
     * Lazily loaded actuals of every month, per budget side ('current' or 'previous').
     *
     * @var array<string, array<int, MonthCategoryActuals>>
     */
    private array $actualsMemo = [];

    public function __construct(
        private readonly Budget $budget,
        private readonly ?Budget $previousBudget,
    ) {}

    /**
     * The net actual amount of the previous month (January: December of the previous Budget in
     * execution) when it had a positive operation and the net is above 0; otherwise null.
     *
     * @param  int|null  $lineId  the line in the Budget of the month read; in January the line of
     *                            the same list Category in the previous Budget, null without one
     */
    public function before(bool $inPreviousBudget, int $month, ?int $lineId): ?int
    {
        if ($month > 1) {
            $actuals = $this->actualsOf($inPreviousBudget)[$month - 1] ?? null;
        } elseif (! $inPreviousBudget && $this->previousBudget !== null) {
            $actuals = $this->actualsOf(true)[12] ?? null;
        } else {
            return null;
        }

        if ($actuals === null || $lineId === null) {
            return null;
        }

        $actual = $actuals->actual($lineId);

        return $actuals->hasPositiveAmount($lineId) && $actual > 0 ? $actual : null;
    }

    /**
     * One query per budget, whatever the number of months read.
     *
     * @return array<int, MonthCategoryActuals>
     */
    private function actualsOf(bool $inPreviousBudget): array
    {
        $key = $inPreviousBudget ? 'previous' : 'current';

        if (array_key_exists($key, $this->actualsMemo)) {
            return $this->actualsMemo[$key];
        }

        $budget = $inPreviousBudget ? $this->previousBudget : $this->budget;

        return $this->actualsMemo[$key] = $budget === null
            ? []
            : MonthCategoryActuals::forMonths($budget, range(1, 12));
    }
}
