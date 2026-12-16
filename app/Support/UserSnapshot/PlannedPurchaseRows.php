<?php

namespace App\Support\UserSnapshot;

use App\Enums\CategoryType;
use App\Models\PlannedPurchase;
use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * The `planned_purchases` of a snapshot of version 14 (ADR-0118): each row names an expense
 * Category of the snapshot and, optionally, one of its Financial Operations. Versions 1 to
 * 13 carry none.
 */
final class PlannedPurchaseRows
{
    /**
     * The rows `user:backup` writes for a User, in the order they were added.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function forUser(User $user): array
    {
        return $user->plannedPurchases()
            ->orderBy('id')
            ->get()
            ->map(fn (PlannedPurchase $purchase): array => [
                'id' => $purchase->id,
                'category_id' => $purchase->category_id,
                'year' => $purchase->year,
                'month' => $purchase->month,
                'description' => $purchase->description,
                'amount_minor_units' => $purchase->amount_minor_units,
                'is_approximate' => $purchase->is_approximate,
                'in_plan_year' => $purchase->in_plan_year,
                'in_plan_month' => $purchase->in_plan_month,
                'in_plan_amount_minor_units' => $purchase->in_plan_amount_minor_units,
                'bought_on' => $purchase->bought_on?->toDateString(),
                'financial_operation_id' => $purchase->financial_operation_id,
                'created_at' => $purchase->created_at?->toIso8601String(),
                'updated_at' => $purchase->updated_at?->toIso8601String(),
            ])
            ->all();
    }

    /**
     * @param  array<string, mixed>  $snapshot  with its `categories` and `financial_operations`
     *
     * @throws UserSnapshotException
     */
    public static function assertValid(array $snapshot): void
    {
        $rows = $snapshot['planned_purchases'] ?? null;

        if (! is_array($rows)) {
            throw new UserSnapshotException('Snapshot planned_purchases must be a list.');
        }

        $categoryTypes = array_column($snapshot['categories'], 'type', 'id');
        $operationIds = array_flip(array_column($snapshot['financial_operations'], 'id'));

        foreach ($rows as $index => $row) {
            if (! is_array($row)) {
                throw new UserSnapshotException("Snapshot planned purchase #{$index} must be an object.");
            }

            self::assertRelations($row, $index, $categoryTypes, $operationIds);
            self::assertValues($row, $index);
            self::assertInPlan($row, $index);
        }
    }

    /**
     * Writes rows that passed `assertValid`, pointing at the restored Categories and operations.
     *
     * @param  list<array<string, mixed>>  $rows
     * @param  array<int, int>  $categoryIdMap  snapshot Category id => restored Category id
     * @param  array<int, int>  $operationIdMap  snapshot operation id => restored operation id
     */
    public static function restore(User $targetUser, array $rows, array $categoryIdMap, array $operationIdMap): void
    {
        PlannedPurchase::query()->insert(array_map(fn (array $row): array => [
            'user_id' => $targetUser->id,
            'category_id' => $categoryIdMap[$row['category_id']],
            'year' => $row['year'],
            'month' => $row['month'],
            'description' => $row['description'],
            'amount_minor_units' => $row['amount_minor_units'],
            'is_approximate' => $row['is_approximate'],
            'in_plan_year' => $row['in_plan_year'] ?? null,
            'in_plan_month' => $row['in_plan_month'] ?? null,
            'in_plan_amount_minor_units' => $row['in_plan_amount_minor_units'] ?? null,
            'bought_on' => $row['bought_on'] ?? null,
            'financial_operation_id' => isset($row['financial_operation_id']) ? $operationIdMap[$row['financial_operation_id']] : null,
            'created_at' => isset($row['created_at']) ? Carbon::parse($row['created_at']) : now(),
            'updated_at' => isset($row['updated_at']) ? Carbon::parse($row['updated_at']) : now(),
        ], $rows));
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<int, mixed>  $categoryTypes  snapshot Category id => type
     * @param  array<int, int>  $operationIds  keyed by snapshot operation id
     */
    private static function assertRelations(array $row, int|string $index, array $categoryTypes, array $operationIds): void
    {
        $categoryId = $row['category_id'] ?? null;
        $operationId = $row['financial_operation_id'] ?? null;

        if (! is_int($categoryId) || ! isset($categoryTypes[$categoryId])) {
            throw new UserSnapshotException("Snapshot planned purchase #{$index} points at an unknown category.");
        }

        if ($categoryTypes[$categoryId] !== CategoryType::Expense->value) {
            throw new UserSnapshotException("Snapshot planned purchase #{$index} points at a category that is not an expense.");
        }

        if ($operationId !== null && (! is_int($operationId) || ! isset($operationIds[$operationId]))) {
            throw new UserSnapshotException("Snapshot planned purchase #{$index} points at an unknown financial operation.");
        }
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private static function assertValues(array $row, int|string $index): void
    {
        $description = $row['description'] ?? null;
        $boughtOn = $row['bought_on'] ?? null;

        if (! is_string($description) || $description === '' || mb_strlen($description) > 255) {
            throw new UserSnapshotException("Snapshot planned purchase #{$index} has an invalid description.");
        }

        if (! self::isWholeNumber($row['amount_minor_units'] ?? null, 1) || $row['amount_minor_units'] > PlannedPurchase::MAX_AMOUNT_MINOR_UNITS) {
            throw new UserSnapshotException("Snapshot planned purchase #{$index} amount_minor_units must be a whole number above 0 and at most ".PlannedPurchase::MAX_AMOUNT_MINOR_UNITS.'.');
        }

        if (! is_bool($row['is_approximate'] ?? null)) {
            throw new UserSnapshotException("Snapshot planned purchase #{$index} is_approximate must be true or false.");
        }

        if (! self::isMonth($row['year'] ?? null, $row['month'] ?? null)) {
            throw new UserSnapshotException("Snapshot planned purchase #{$index} has an invalid month.");
        }

        if ($boughtOn !== null && (! is_string($boughtOn) || ! BalanceReconciliationRows::isCalendarDay($boughtOn))) {
            throw new UserSnapshotException("Snapshot planned purchase #{$index} has an invalid bought_on.");
        }
    }

    /**
     * The three in-plan fields are all empty or all set.
     *
     * @param  array<string, mixed>  $row
     */
    private static function assertInPlan(array $row, int|string $index): void
    {
        $year = $row['in_plan_year'] ?? null;
        $month = $row['in_plan_month'] ?? null;
        $amount = $row['in_plan_amount_minor_units'] ?? null;

        if ($year === null && $month === null && $amount === null) {
            return;
        }

        if (! self::isMonth($year, $month) || ! self::isWholeNumber($amount, 0)) {
            throw new UserSnapshotException("Snapshot planned purchase #{$index} has invalid in-plan fields.");
        }
    }

    private static function isMonth(mixed $year, mixed $month): bool
    {
        return self::isWholeNumber($year, 1) && $year <= 9999
            && self::isWholeNumber($month, 1) && $month <= 12;
    }

    private static function isWholeNumber(mixed $value, int $minimum): bool
    {
        return is_int($value) && $value >= $minimum;
    }
}
