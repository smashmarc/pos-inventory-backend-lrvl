<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;
use App\Support\Abilities;

class CustomerPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Abilities::CUSTOMER_VIEW_ANY);
    }

    public function view(User $user, Customer $customer): bool
    {
        return $user->can(Abilities::CUSTOMER_VIEW);
    }

    public function create(User $user): bool
    {
        return $user->can(Abilities::CUSTOMER_CREATE);
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->can(Abilities::CUSTOMER_UPDATE);
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->can(Abilities::CUSTOMER_DELETE);
    }
}
