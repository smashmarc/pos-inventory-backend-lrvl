<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use Spatie\Permission\Models\Role;

class RoleService extends BaseService
{
    protected array  $searchable       = ['name'];
    protected array  $sortable         = ['name', 'created_at', 'updated_at'];
    protected array  $defaultWithCount = ['permissions', 'users'];
    protected string $defaultSort      = 'name';
    protected string $defaultOrder     = 'asc';

    protected function model(): string
    {
        return Role::class;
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
