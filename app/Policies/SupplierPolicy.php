<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;
use App\Support\Abilities;

class SupplierPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Abilities::SUPPLIER_VIEW_ANY);
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return $user->can(Abilities::SUPPLIER_VIEW);
    }

    public function create(User $user): bool
    {
        return $user->can(Abilities::SUPPLIER_CREATE);
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $user->can(Abilities::SUPPLIER_UPDATE);
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $user->can(Abilities::SUPPLIER_DELETE);
    }
}
