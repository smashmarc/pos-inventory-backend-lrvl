<?php

namespace App\Policies;

use App\Models\Stock;
use App\Models\User;
use App\Support\Abilities;

class StockPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Abilities::STOCK_VIEW_ANY);
    }

    public function adjust(User $user, Stock $stock): bool
    {
        return $user->can(Abilities::STOCK_ADJUST);
        // Stock quantity must not go below 0 — enforced at StockService level
    }
}
