<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics',     'description' => 'Electronic devices and accessories'],
            ['name' => 'Office Supplies', 'description' => 'Stationery and office consumables'],
            ['name' => 'Furniture',       'description' => 'Office and home furniture'],
            ['name' => 'Beverages',       'description' => 'Drinks and refreshments'],
            ['name' => 'Cleaning',        'description' => 'Cleaning products and supplies'],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(['name' => $data['name']], [...$data, 'is_active' => true]);
        }
    }
}
