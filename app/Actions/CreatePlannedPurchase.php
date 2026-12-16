<?php

namespace App\Actions;

use App\Models\PlannedPurchase;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Adds a Planned Purchase and joins its Category to the Budget in execution of
 * the purchase year, as a first use does (ADR-0118, "Category").
 */
class CreatePlannedPurchase
{
    public function __construct(private readonly JoinPlannedPurchaseCategory $join) {}

    /**
     * @param  array{description: string, year: int, month: int, category_id: int, amount_minor_units: int, is_approximate?: bool}  $validated
     */
    public function handle(User $user, array $validated): PlannedPurchase
    {
        return DB::transaction(function () use ($user, $validated): PlannedPurchase {
            $purchase = $user->plannedPurchases()->create([
                'category_id' => $validated['category_id'],
                'year' => $validated['year'],
                'month' => $validated['month'],
                'description' => $validated['description'],
                'amount_minor_units' => $validated['amount_minor_units'],
                'is_approximate' => $validated['is_approximate'] ?? false,
            ]);

            $this->join->handle($user, $purchase);

            return $purchase;
        });
    }
}
