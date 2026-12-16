<?php

namespace App\Actions;

use App\Models\PlannedPurchase;
use Illuminate\Support\Facades\DB;

class DeletePlannedPurchase
{
    public function handle(PlannedPurchase $purchase): void
    {
        DB::transaction(function () use ($purchase): void {
            $purchase->delete();
        });
    }
}
