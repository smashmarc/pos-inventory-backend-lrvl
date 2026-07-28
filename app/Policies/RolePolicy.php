<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Abilities;
use Spatie\Permission\Models\Role;

class RolePolicy extends Policy
{
    public function viewAny(User $user): bool  { return $user->can(Abilities::ROLE_VIEW_ANY); }
    public function view(User $user, Role $role): bool { return $user->can(Abilities::ROLE_VIEW); }
    public function create(User $user): bool   { return $user->can(Abilities::ROLE_CREATE); }
    public function update(User $user, Role $role): bool { return $user->can(Abilities::ROLE_UPDATE); }
    public function delete(User $user, Role $role): bool { return $user->can(Abilities::ROLE_DELETE); }
    public function syncPermissions(User $user, Role $role): bool { return $user->can(Abilities::ROLE_SYNC_PERMISSIONS); }
}
