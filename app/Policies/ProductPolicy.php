<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use App\Support\Abilities;

class ProductPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Abilities::PRODUCT_VIEW_ANY);
    }

    public function view(User $user, Product $product): bool
    {
        return $user->can(Abilities::PRODUCT_VIEW);
    }

    public function create(User $user): bool
    {
        return $user->can(Abilities::PRODUCT_CREATE);
    }

    public function update(User $user, Product $product): bool
    {
        return $user->can(Abilities::PRODUCT_UPDATE);
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->can(Abilities::PRODUCT_DELETE);
    }
}
