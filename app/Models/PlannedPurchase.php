<?php

namespace App\Models;

use Database\Factories\PlannedPurchaseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A one-off purchase planned for a month (ADR-0118).
 *
 * @property int $id
 * @property int $user_id
 * @property int $category_id
 * @property int $year
 * @property int $month
 * @property string $description
 * @property int $amount_minor_units
 * @property bool $is_approximate
 * @property int|null $in_plan_year
 * @property int|null $in_plan_month
 * @property int|null $in_plan_amount_minor_units
 * @property Carbon|null $bought_on
 * @property int|null $financial_operation_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'user_id',
    'category_id',
    'year',
    'month',
    'description',
    'amount_minor_units',
    'is_approximate',
    'in_plan_year',
    'in_plan_month',
    'in_plan_amount_minor_units',
    'bought_on',
    'financial_operation_id',
])]
class PlannedPurchase extends Model
{
    /** Upper bound of one purchase amount (a trillion grosz), so a sum of purchases stays an `int`. */
    public const MAX_AMOUNT_MINOR_UNITS = 1_000_000_000_000;

    /** @use HasFactory<PlannedPurchaseFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'month' => 'integer',
            'amount_minor_units' => 'integer',
            'is_approximate' => 'boolean',
            'in_plan_year' => 'integer',
            'in_plan_month' => 'integer',
            'in_plan_amount_minor_units' => 'integer',
            'bought_on' => 'date',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
