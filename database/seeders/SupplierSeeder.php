<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name'           => 'TechSource Inc.',
                'contact_person' => 'James Rivera',
                'email'          => 'james@techsource.com',
                'phone'          => '+1-555-0101',
                'address'        => '12 Silicon Ave, San Jose, CA',
            ],
            [
                'name'           => 'OfficeWorld Co.',
                'contact_person' => 'Maria Santos',
                'email'          => 'maria@officeworld.com',
                'phone'          => '+1-555-0202',
                'address'        => '45 Commerce St, Chicago, IL',
            ],
            [
                'name'           => 'FurniPro Ltd.',
                'contact_person' => 'David Lee',
                'email'          => 'david@furnipro.com',
                'phone'          => '+1-555-0303',
                'address'        => '88 Woodwork Blvd, Atlanta, GA',
            ],
            [
                'name'           => 'DailyGoods Dist.',
                'contact_person' => 'Sophia Chen',
                'email'          => 'sophia@dailygoods.com',
                'phone'          => '+1-555-0404',
                'address'        => '7 Market Lane, Houston, TX',
            ],
        ];

        foreach ($suppliers as $data) {
            Supplier::firstOrCreate(['name' => $data['name']], [...$data, 'is_active' => true]);
        }
    }
}
