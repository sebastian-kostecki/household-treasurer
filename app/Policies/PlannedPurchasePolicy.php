<?php

namespace App\Policies;

use App\Models\PlannedPurchase;
use App\Models\User;

class PlannedPurchasePolicy
{
    public function update(User $user, PlannedPurchase $plannedPurchase): bool
    {
        return $user->id === $plannedPurchase->user_id;
    }

    public function delete(User $user, PlannedPurchase $plannedPurchase): bool
    {
        return $user->id === $plannedPurchase->user_id;
    }
}
