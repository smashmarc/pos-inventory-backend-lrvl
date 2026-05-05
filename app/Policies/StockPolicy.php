<?php

namespace App\Policies;

use App\Models\Stock;
use App\Models\User;

class StockPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can('stock.viewAny');
    }

    public function adjust(User $user, Stock $stock): bool
    {
        return $user->can('stock.adjust');
        // Stock quantity must not go below 0 — enforced at StockService level
    }
}
