<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService
{
    protected array  $searchable  = ['name', 'email'];
    protected array  $sortable    = ['name', 'email', 'created_at', 'updated_at'];
    protected array  $defaultWith = ['roles'];

    protected function model(): string
    {
        return User::class;
    }

    public function create(array $data): User
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->assignRole($data['roles']);

        return $user->load('roles');
    }

    public function update(User $user, array $data): User
    {
        $user->update(array_filter([
            'name'     => $data['name'] ?? null,
            'email'    => $data['email'] ?? null,
            'password' => isset($data['password']) ? Hash::make($data['password']) : null,
        ]));

        if (isset($data['roles']) && $user->id !== auth()->user()?->getKey()) {
            $user->syncRoles($data['roles']);
        }

        return $user->fresh('roles');
    }

    public function delete(User $user): void
    {
        $user->delete();
    }

    public function deactivate(User $user): User
    {
        $user->update(['is_active' => false]);
        return $user;
    }
}
