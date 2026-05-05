<?php

namespace App\Policies;

use App\Models\StockMovement;
use App\Models\User;

class StockMovementPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can('stock_movement.viewAny');
    }

    public function view(User $user, StockMovement $stockMovement): bool
    {
        return $user->can('stock_movement.view');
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
