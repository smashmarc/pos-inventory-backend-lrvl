<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'  => 'Maria Manager',
                'email' => 'manager@inventory.com',
                'role'  => Role::Manager->value,
            ],
            [
                'name'  => 'Sam Staff',
                'email' => 'staff@inventory.com',
                'role'  => Role::Staff->value,
            ],
            [
                'name'  => 'Alex Staff',
                'email' => 'staff2@inventory.com',
                'role'  => Role::Staff->value,
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'      => $data['name'],
                    'password'  => Hash::make('password'),
                    'is_active' => true,
                ],
            );

            $user->assignRole($data['role']);
        }
    }
}
