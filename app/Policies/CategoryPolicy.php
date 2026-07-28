<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;
use App\Support\Abilities;

class CategoryPolicy extends Policy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Abilities::CATEGORY_VIEW_ANY);
    }

    public function view(User $user, Category $category): bool
    {
        return $user->can(Abilities::CATEGORY_VIEW);
    }

    public function create(User $user): bool
    {
        return $user->can(Abilities::CATEGORY_CREATE);
    }

    public function update(User $user, Category $category): bool
    {
        return $user->can(Abilities::CATEGORY_UPDATE);
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->can(Abilities::CATEGORY_DELETE);
    }
}
