<?php

namespace App\Concerns;

use App\Enums\CategoryType;
use App\Enums\Rhythm;
use App\Models\Category;
use App\Models\PlannedPurchase;
use App\Support\AppDay;
use App\Support\CategoryRhythms;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Validator;

/**
 * The rules of a Planned Purchase (ADR-0118, "Record" and "Rhythms").
 */
trait PlannedPurchaseValidationRules
{
    /**
     * @return array{description: string, year: int, month: int, category_id: int, amount_minor_units: int, is_approximate?: bool}
     */
    public function plannedPurchasePayload(): array
    {
        /** @var array{description: string, year: int, month: int, category_id: int, amount_minor_units: int, is_approximate?: bool} */
        return $this->validated();
    }

    /**
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
     */
    protected function plannedPurchaseRules(): array
    {
        return [
            'description' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1', 'max:9999'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'category_id' => ['required', 'integer'],
            'amount_minor_units' => ['required', 'integer', 'min:1', 'max:'.PlannedPurchase::MAX_AMOUNT_MINOR_UNITS],
            'is_approximate' => ['boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var PlannedPurchase|null $purchase */
            $purchase = $this->route('planned_purchase');
            $purchase = $purchase instanceof PlannedPurchase ? $purchase : null;

            $year = $this->integer('year');
            $month = $this->integer('month');

            $this->validatePurchaseMonth($validator, $purchase, $year, $month);
            $this->validatePurchaseCategory($validator, $purchase, $year, $month);
        });
    }

    private function validatePurchaseMonth(Validator $validator, ?PlannedPurchase $purchase, int $year, int $month): void
    {
        if ($validator->errors()->hasAny(['year', 'month'])) {
            return;
        }

        $today = AppDay::today();

        if ($year * 12 + $month >= $today->year * 12 + $today->month) {
            return;
        }

        $isUnchangedMonth = $purchase instanceof PlannedPurchase
            && $purchase->year === $year
            && $purchase->month === $month;

        if (! $isUnchangedMonth) {
            $validator->errors()->add('month', __('The month cannot be before the current month.'));
        }
    }

    private function validatePurchaseCategory(Validator $validator, ?PlannedPurchase $purchase, int $year, int $month): void
    {
        if ($validator->errors()->has('category_id')) {
            return;
        }

        $category = Category::query()
            ->where('user_id', $this->user()?->id)
            ->find($this->integer('category_id'));

        if (! $category instanceof Category || $category->type !== CategoryType::Expense) {
            $validator->errors()->add('category_id', __('Choose an expense category.'));

            return;
        }

        $isUnchangedCategory = $purchase instanceof PlannedPurchase && $purchase->category_id === $category->id;

        if ($category->isArchived() && ! $isUnchangedCategory) {
            $validator->errors()->add('category_id', __('An archived category cannot take a purchase.'));

            return;
        }

        if ($validator->errors()->has('month')) {
            return;
        }

        if (CategoryRhythms::forCategoryIds([$category->id])->rhythmIn($category->id, $year, $month) === Rhythm::FixedCharge) {
            $validator->errors()->add('category_id', __('A fixed charge does not take a purchase — add the amount to the month plan.'));
        }
    }
}
