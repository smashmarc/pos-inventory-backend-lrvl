<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreUserRequest;
use App\Http\Requests\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        $users = $this->userService->paginate(
            perPage: request()->integer('per_page', 15),
            search:  request()->string('search')->toString(),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'desc')->toString(),
        );

        return UserResource::collection($users)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $this->authorize('create', User::class);

        $user = $this->userService->create($request->validated());

        return (new UserResource($user))
            ->additional(['status' => true, 'message' => 'User created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(User $user): JsonResponse
    {
        $this->authorize('view', $user);

        $user->loadMissing('roles');

        return (new UserResource($user))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $this->authorize('update', $user);

        $user = $this->userService->update($user, $request->validated());

        return (new UserResource($user))
            ->additional(['status' => true, 'message' => 'User updated successfully.'])
            ->response();
    }

    public function destroy(User $user): JsonResponse
    {
        $this->authorize('delete', $user);

        $this->userService->delete($user);

        return $this->deleted('User deleted successfully.');
    }

    public function deactivate(User $user): JsonResponse
    {
        $this->authorize('deactivate', $user);

        $user = $this->userService->deactivate($user);

        return (new UserResource($user))
            ->additional(['status' => true, 'message' => 'User deactivated successfully.'])
            ->response();
    }
}
