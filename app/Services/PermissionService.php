<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;

class PermissionService extends BaseService
{
    protected array  $searchable   = ['name'];
    protected array  $sortable     = ['name', 'created_at', 'updated_at'];
    protected string $defaultSort  = 'name';
    protected string $defaultOrder = 'asc';

    protected function model(): string
    {
        return Permission::class;
    }

    public function all(): Collection
    {
        return Permission::query()->orderBy('name')->get();
    }

    public function create(array $data): Permission
    {
        return Permission::create(['name' => $data['name'], 'guard_name' => 'api']);
    }

    public function update(Permission $permission, array $data): Permission
    {
        $permission->update(['name' => $data['name']]);
        return $permission->fresh();
    }

    public function delete(Permission $permission): void
    {
        $permission->delete();
    }
}
