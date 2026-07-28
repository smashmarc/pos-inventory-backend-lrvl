<?php
namespace App\Policies;

use App\Models\ProductLot;
use App\Models\User;
use App\Support\Abilities;

class ProductLotPolicy extends Policy
{
    public function viewAny(User $user): bool  { return $user->can(Abilities::PRODUCT_LOT_VIEW_ANY); }
    public function view(User $user, ProductLot $lot): bool { return $user->can(Abilities::PRODUCT_LOT_VIEW); }
    public function create(User $user): bool   { return $user->can(Abilities::PRODUCT_LOT_CREATE); }
    public function update(User $user, ProductLot $lot): bool { return $user->can(Abilities::PRODUCT_LOT_UPDATE); }
    public function delete(User $user, ProductLot $lot): bool { return $user->can(Abilities::PRODUCT_LOT_DELETE); }
}
