<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Abilities;

class UserPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Abilities::USER_VIEW_ANY);
    }

    public function view(User $user, User $model): bool
    {
        return $user->can(Abilities::USER_VIEW);
    }

    public function create(User $user): bool
    {
        return $user->can(Abilities::USER_CREATE);
    }

    public function update(User $user, User $model): bool
    {
        // Role changes on own account are additionally blocked at service level
        return $user->can(Abilities::USER_UPDATE);
    }

    public function delete(User $user, User $model): bool
    {
        return $user->can(Abilities::USER_DELETE) && $user->id !== $model->id;
    }

    public function deactivate(User $user, User $model): bool
    {
        return $user->can(Abilities::USER_DEACTIVATE) && $user->id !== $model->id;
    }
}
