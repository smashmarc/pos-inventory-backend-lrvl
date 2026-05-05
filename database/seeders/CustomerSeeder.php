<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name'    => 'Alice Reyes',
                'email'   => 'alice.reyes@example.com',
                'phone'   => '+1-555-1001',
                'address' => '23 Maple St, Portland, OR',
                'notes'   => null,
            ],
            [
                'name'    => 'Bob Tan',
                'email'   => 'bob.tan@example.com',
                'phone'   => '+1-555-1002',
                'address' => '7 Oak Ave, Seattle, WA',
                'notes'   => 'Prefers invoice via email.',
            ],
            [
                'name'    => 'Carla Mendoza',
                'email'   => 'carla.m@example.com',
                'phone'   => '+1-555-1003',
                'address' => '101 Pine Rd, Denver, CO',
                'notes'   => null,
            ],
            [
                'name'    => 'Daniel Park',
                'email'   => 'daniel.park@example.com',
                'phone'   => '+1-555-1004',
                'address' => '55 Cedar Blvd, Austin, TX',
                'notes'   => 'Corporate account — net 30 terms.',
            ],
            [
                'name'    => 'Eva Torres',
                'email'   => 'eva.torres@example.com',
                'phone'   => '+1-555-1005',
                'address' => '88 Birch Lane, Miami, FL',
                'notes'   => null,
            ],
        ];

        foreach ($customers as $data) {
            Customer::firstOrCreate(['email' => $data['email']], [...$data, 'is_active' => true]);
        }
    }
}
