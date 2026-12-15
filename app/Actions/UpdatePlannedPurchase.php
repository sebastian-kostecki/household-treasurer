<?php

namespace App\Actions;

use App\Models\PlannedPurchase;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Edits a Planned Purchase. The in-plan fields, the purchase part, the bought
 * date and the operation link are never written here (S-64, S-65).
 */
class UpdatePlannedPurchase
{
    public function __construct(private readonly JoinPlannedPurchaseCategory $join) {}

    /**
     * @param  array{description: string, year: int, month: int, category_id: int, amount_minor_units: int, is_approximate?: bool}  $validated
     */
    public function handle(User $user, PlannedPurchase $purchase, array $validated): PlannedPurchase
    {
        return DB::transaction(function () use ($user, $purchase, $validated): PlannedPurchase {
            $purchase->update([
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
