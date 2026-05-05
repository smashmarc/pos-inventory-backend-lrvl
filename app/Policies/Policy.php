<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;

abstract class Policy
{
    public function before(User $user): ?bool
    {
        return $user->hasRole(Role::Admin->value) ? true : null;
    }
}
