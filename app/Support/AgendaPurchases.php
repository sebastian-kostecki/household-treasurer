<?php

namespace App\Support;

use App\Enums\BudgetPhase;
use App\Enums\CategoryType;
use App\Enums\Rhythm;
use App\Models\Category;
use App\Models\PlannedPurchase;
use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * The Planned Purchases of the Agenda (ADR-0118, "Agenda"): the unbought purchases
 * grouped into overdue, the App Day month and later months, and Y, the sum of the
 * month's purchases. Read on the server; the client only formats.
 *
 * A purchase whose Category is a Fixed Charge in its month needs another Category and
 * stays out of Y. Irregular and archived Categories stay in.
 *
 * @phpstan-type PurchaseItem array{id: int, description: string, year: int, month: int, category_id: int, name: string, icon: string, color: string, is_archived: bool, amount_minor_units: int, is_approximate: bool, needs_other_category: bool}
 * @phpstan-type PurchaseMonth array{year: int, month: int, budget_missing: bool, items: list<PurchaseItem>}
 */
final class AgendaPurchases
{
    /**
     * @return array{overdue: list<PurchaseItem>, current: list<PurchaseItem>, later: list<PurchaseMonth>, total_minor_units: int, total_is_approximate: bool, current_budget_missing: bool}
     */
    public static function forUser(User $user, CarbonImmutable $today): array
    {
        $purchases = PlannedPurchase::query()
            ->with('category')
            ->where('user_id', $user->id)
            ->whereNull('bought_on')
            ->orderBy('year')
            ->orderBy('month')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $rhythms = CategoryRhythms::forCategoryIds($purchases->pluck('category_id')->unique()->all());
        $executionYears = array_flip($user->budgets()
            ->where('phase', BudgetPhase::Execution)
            ->pluck('year')
            ->all());

        $todayIndex = $today->year * 12 + $today->month;
        $overdue = [];
        $current = [];
        $later = [];
        $total = 0;
        $approximate = false;

        foreach ($purchases as $purchase) {
            $index = $purchase->year * 12 + $purchase->month;
            $item = self::item($purchase, $rhythms);

            if ($index < $todayIndex) {
                $overdue[] = $item;
            } elseif ($index === $todayIndex) {
                $current[] = $item;

                if (! $item['needs_other_category']) {
                    $total += $item['amount_minor_units'];
                    $approximate = $approximate || $item['is_approximate'];
                }
            } else {
                $key = $purchase->year.'-'.$purchase->month;
                $later[$key] ??= [
                    'year' => $purchase->year,
                    'month' => $purchase->month,
                    'budget_missing' => ! isset($executionYears[$purchase->year]),
                    'items' => [],
                ];
                $later[$key]['items'][] = $item;
            }
        }

        return [
            'overdue' => $overdue,
            'current' => $current,
            'later' => array_values($later),
            'total_minor_units' => $total,
            'total_is_approximate' => $approximate,
            'current_budget_missing' => ! isset($executionYears[$today->year]),
        ];
    }

    /**
     * What the dialog offers: the active expense list Categories whose Rhythm is not a
     * Fixed Charge. Every month from the App Day month on reads the latest Rhythm entry,
     * so the Rhythm of the App Day month decides.
     *
     * @return list<array{id: int, name: string, icon: string, color: string, group: array{id: int, name: string}|null}>
     */
    public static function categoryOptions(User $user, CarbonImmutable $today): array
    {
        $categories = Category::query()
            ->with('group')
            ->where('user_id', $user->id)
            ->where('type', CategoryType::Expense->value)
            ->whereNull('archived_at')
            ->orderBy('sort_order')
            ->orderBy('name_key')
            ->orderBy('id')
            ->get();

        $rhythms = CategoryRhythms::forCategoryIds($categories->modelKeys());
        $options = [];

        foreach ($categories as $category) {
            if ($rhythms->rhythmIn($category->id, $today->year, $today->month) === Rhythm::FixedCharge) {
                continue;
            }

            $options[] = [
                ...CategoryAppearance::pickerOption($category),
                'group' => CategoryAppearance::group($category),
            ];
        }

        return $options;
    }

    /**
     * @return PurchaseItem
     */
    private static function item(PlannedPurchase $purchase, CategoryRhythms $rhythms): array
    {
        $category = $purchase->category;

        return [
            'id' => $purchase->id,
            'description' => $purchase->description,
            'year' => $purchase->year,
            'month' => $purchase->month,
            'category_id' => $purchase->category_id,
            'name' => $category->name,
            ...CategoryAppearance::fields($category),
            'is_archived' => $category->archived_at !== null,
            'amount_minor_units' => $purchase->amount_minor_units,
            'is_approximate' => $purchase->is_approximate,
            'needs_other_category' => $rhythms->rhythmIn($purchase->category_id, $purchase->year, $purchase->month) === Rhythm::FixedCharge,
        ];
    }
}
