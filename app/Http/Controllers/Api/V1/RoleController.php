<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreRoleRequest;
use App\Http\Requests\V1\SyncRolePermissionsRequest;
use App\Http\Requests\V1\UpdateRoleRequest;
use App\Http\Resources\V1\RoleResource;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(private RoleService $roleService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Role::class);

        $roles = $this->roleService->paginate(
            perPage: request()->integer('per_page', 15),
            search:  request()->string('search')->toString(),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'asc')->toString(),
        );

        return RoleResource::collection($roles)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $this->authorize('create', Role::class);

        $role = $this->roleService->create($request->validated());

        return (new RoleResource($role))
            ->additional(['status' => true, 'message' => 'Role created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Role $role): JsonResponse
    {
        $this->authorize('view', $role);

        $role = $this->roleService->find($role);

        return (new RoleResource($role))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        $this->authorize('update', $role);

        $role = $this->roleService->update($role, $request->validated());

        return (new RoleResource($role))
            ->additional(['status' => true, 'message' => 'Role updated successfully.'])
            ->response();
    }

    public function destroy(Role $role): JsonResponse
    {
        $this->authorize('delete', $role);

        $this->roleService->delete($role);

        return $this->deleted('Role deleted successfully.');
    }

    public function syncPermissions(SyncRolePermissionsRequest $request, Role $role): JsonResponse
    {
        $this->authorize('syncPermissions', $role);

        $role = $this->roleService->syncPermissions($role, $request->input('permissions'));

        return (new RoleResource($role))
            ->additional(['status' => true, 'message' => 'Permissions updated successfully.'])
            ->response();
    }
}
