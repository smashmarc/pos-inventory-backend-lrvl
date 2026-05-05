<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Role;

class RoleService
{
    public function list(int $perPage = 15, string $search = ''): LengthAwarePaginator
    {
        $search = trim($search);

        return Role::query()
            ->withCount(['permissions', 'users'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function find(Role $role): Role
    {
        return $role->load('permissions');
    }

    public function create(array $data): Role
    {
        $role = Role::create(['name' => $data['name'], 'guard_name' => 'api']);
        return $role->load('permissions')->loadCount(['permissions', 'users']);
    }

    public function update(Role $role, array $data): Role
    {
        $role->update(['name' => $data['name']]);
        return $role->fresh(['permissions'])->loadCount(['permissions', 'users']);
    }

    public function delete(Role $role): void
    {
        if ($role->users()->count() > 0) {
            throw new BusinessException('Cannot delete a role that is assigned to users.');
        }
        $role->delete();
    }

    public function syncPermissions(Role $role, array $permissions): Role
    {
        $role->syncPermissions($permissions);
        return $role->fresh(['permissions'])->loadCount(['permissions', 'users']);
    }
}
