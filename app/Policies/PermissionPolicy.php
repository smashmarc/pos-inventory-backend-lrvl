<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Abilities;
use Spatie\Permission\Models\Permission;

class PermissionPolicy extends Policy
{
    public function viewAny(User $user): bool  { return $user->can(Abilities::PERMISSION_VIEW_ANY); }
    public function view(User $user, Permission $permission): bool { return $user->can(Abilities::PERMISSION_VIEW); }
    public function create(User $user): bool   { return $user->can(Abilities::PERMISSION_CREATE); }
    public function update(User $user, Permission $permission): bool { return $user->can(Abilities::PERMISSION_UPDATE); }
    public function delete(User $user, Permission $permission): bool { return $user->can(Abilities::PERMISSION_DELETE); }
}
