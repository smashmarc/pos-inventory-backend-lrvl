<?php

namespace App\Policies;

use App\Models\StockMovement;
use App\Models\User;
use App\Support\Abilities;

class StockMovementPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Abilities::STOCK_MOVEMENT_VIEW_ANY);
    }

    public function view(User $user, StockMovement $stockMovement): bool
    {
        return $user->can(Abilities::STOCK_MOVEMENT_VIEW);
    }

    public function create(User $user): bool
    {
        return false; // created internally by StockService only
    }

    public function update(User $user, StockMovement $stockMovement): bool
    {
        return false; // immutable
    }

    public function delete(User $user, StockMovement $stockMovement): bool
    {
        return false; // immutable
    }
}
