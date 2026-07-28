<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class,        // depends on Category + Supplier
            CustomerSeeder::class,
            ProductLotSeeder::class,     // depends on Product
            PurchaseOrderSeeder::class,  // depends on Supplier + Product
            TransactionSeeder::class,    // depends on User + Customer + Product
        ]);
    }
}
