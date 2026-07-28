<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StorePermissionRequest;
use App\Http\Requests\V1\UpdatePermissionRequest;
use App\Http\Resources\V1\PermissionResource;
use App\Services\PermissionService;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function __construct(private PermissionService $permissionService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Permission::class);

        $all = request()->boolean('all');

        if ($all) {
            $permissions = $this->permissionService->all();
            return PermissionResource::collection($permissions)
                ->additional(['status' => true, 'message' => ''])
                ->response();
        }

        $permissions = $this->permissionService->paginate(
            perPage: request()->integer('per_page', 50),
            search:  request()->string('search')->toString(),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'asc')->toString(),
        );

        return PermissionResource::collection($permissions)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function store(StorePermissionRequest $request): JsonResponse
    {
        $this->authorize('create', Permission::class);

        $permission = $this->permissionService->create($request->validated());

        return (new PermissionResource($permission))
            ->additional(['status' => true, 'message' => 'Permission created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Permission $permission): JsonResponse
    {
        $this->authorize('view', $permission);

        return (new PermissionResource($permission))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function update(UpdatePermissionRequest $request, Permission $permission): JsonResponse
    {
        $this->authorize('update', $permission);

        $permission = $this->permissionService->update($permission, $request->validated());

        return (new PermissionResource($permission))
            ->additional(['status' => true, 'message' => 'Permission updated successfully.'])
            ->response();
    }

    public function destroy(Permission $permission): JsonResponse
    {
        $this->authorize('delete', $permission);

        $this->permissionService->delete($permission);

        return $this->deleted('Permission deleted successfully.');
    }
}
