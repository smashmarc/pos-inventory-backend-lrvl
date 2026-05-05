<?php
namespace App\Policies;

use App\Models\ProductLot;
use App\Models\User;

class ProductLotPolicy extends Policy
{
    public function viewAny(User $user): bool  { return $user->can('product_lot.viewAny'); }
    public function view(User $user, ProductLot $lot): bool { return $user->can('product_lot.view'); }
    public function create(User $user): bool   { return $user->can('product_lot.create'); }
    public function update(User $user, ProductLot $lot): bool { return $user->can('product_lot.update'); }
    public function delete(User $user, ProductLot $lot): bool { return $user->can('product_lot.delete'); }
}
