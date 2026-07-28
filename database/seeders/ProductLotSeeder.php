<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductLot;
use Illuminate\Database\Seeder;

class ProductLotSeeder extends Seeder
{
    public function run(): void
    {
        $lots = [
            // Beverages — tracked by lot/expiry
            ['sku' => 'BVRG-0001', 'lot_number' => 'LOT-BVRG001-A', 'expiry_date' => '2027-06-30', 'quantity' => 150, 'notes' => 'Batch from DailyGoods Jan 2026'],
            ['sku' => 'BVRG-0001', 'lot_number' => 'LOT-BVRG001-B', 'expiry_date' => '2026-12-31', 'quantity' => 150, 'notes' => 'Batch from DailyGoods Apr 2026'],
            ['sku' => 'BVRG-0002', 'lot_number' => 'LOT-BVRG002-A', 'expiry_date' => '2027-03-31', 'quantity' => 300, 'notes' => null],
            ['sku' => 'BVRG-0002', 'lot_number' => 'LOT-BVRG002-B', 'expiry_date' => '2026-08-31', 'quantity' => 200, 'notes' => 'Near expiry — use first'],
            ['sku' => 'BVRG-0003', 'lot_number' => 'LOT-BVRG003-A', 'expiry_date' => '2027-01-15', 'quantity' => 80,  'notes' => null],

            // Cleaning supplies — tracked by lot
            ['sku' => 'CLNG-0001', 'lot_number' => 'LOT-CLNG001-A', 'expiry_date' => '2027-12-31', 'quantity' => 60,  'notes' => null],
            ['sku' => 'CLNG-0003', 'lot_number' => 'LOT-CLNG003-A', 'expiry_date' => '2027-09-30', 'quantity' => 75,  'notes' => null],
            ['sku' => 'CLNG-0003', 'lot_number' => 'LOT-CLNG003-B', 'expiry_date' => '2026-07-15', 'quantity' => 10,  'notes' => 'Expires soon — prioritize'],

            // Electronics — no expiry, lot tracking for warranty
            ['sku' => 'ELEC-0001', 'lot_number' => 'LOT-ELEC001-A', 'expiry_date' => null, 'quantity' => 50,  'notes' => 'Warranty batch Jan 2026'],
            ['sku' => 'ELEC-0002', 'lot_number' => 'LOT-ELEC002-A', 'expiry_date' => null, 'quantity' => 80,  'notes' => 'Warranty batch Jan 2026'],
            ['sku' => 'ELEC-0003', 'lot_number' => 'LOT-ELEC003-A', 'expiry_date' => null, 'quantity' => 30,  'notes' => 'Warranty batch Jan 2026'],
        ];

        foreach ($lots as $data) {
            $product = Product::where('sku', $data['sku'])->first();

            if (! $product) {
                continue;
            }

            ProductLot::firstOrCreate(
                ['lot_number' => $data['lot_number']],
                [
                    'product_id'  => $product->id,
                    'expiry_date' => $data['expiry_date'],
                    'quantity'    => $data['quantity'],
                    'notes'       => $data['notes'],
                ],
            );
        }
    }
}
