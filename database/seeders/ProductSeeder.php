<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics  = Category::where('name', 'Electronics')->first();
        $office       = Category::where('name', 'Office Supplies')->first();
        $furniture    = Category::where('name', 'Furniture')->first();
        $beverages    = Category::where('name', 'Beverages')->first();
        $cleaning     = Category::where('name', 'Cleaning')->first();

        $techSource   = Supplier::where('name', 'TechSource Inc.')->first();
        $officeWorld  = Supplier::where('name', 'OfficeWorld Co.')->first();
        $furniPro     = Supplier::where('name', 'FurniPro Ltd.')->first();
        $dailyGoods   = Supplier::where('name', 'DailyGoods Dist.')->first();

        $products = [
            // Electronics
            ['sku' => 'ELEC-0001', 'name' => 'USB-C Hub 7-Port',       'category' => $electronics, 'supplier' => $techSource,  'price' => 29.99,  'unit' => 'pcs',  'reorder_point' => 10, 'stock' => 50,  'type' => 'product'],
            ['sku' => 'ELEC-0002', 'name' => 'Wireless Mouse',          'category' => $electronics, 'supplier' => $techSource,  'price' => 19.99,  'unit' => 'pcs',  'reorder_point' => 15, 'stock' => 80,  'type' => 'product'],
            ['sku' => 'ELEC-0003', 'name' => 'Mechanical Keyboard',     'category' => $electronics, 'supplier' => $techSource,  'price' => 89.99,  'unit' => 'pcs',  'reorder_point' => 5,  'stock' => 30,  'type' => 'product'],
            ['sku' => 'ELEC-0004', 'name' => 'Monitor 24-inch FHD',     'category' => $electronics, 'supplier' => $techSource,  'price' => 199.99, 'unit' => 'pcs',  'reorder_point' => 5,  'stock' => 20,  'type' => 'product'],
            ['sku' => 'ELEC-0005', 'name' => 'HDMI Cable 2m',           'category' => $electronics, 'supplier' => $techSource,  'price' => 9.99,   'unit' => 'pcs',  'reorder_point' => 20, 'stock' => 100, 'type' => 'product'],

            // Office Supplies
            ['sku' => 'OFFC-0001', 'name' => 'A4 Bond Paper (500s)',    'category' => $office,      'supplier' => $officeWorld, 'price' => 6.99,   'unit' => 'ream', 'reorder_point' => 20, 'stock' => 200, 'type' => 'product'],
            ['sku' => 'OFFC-0002', 'name' => 'Ballpen Blue (12s)',       'category' => $office,      'supplier' => $officeWorld, 'price' => 3.49,   'unit' => 'box',  'reorder_point' => 30, 'stock' => 150, 'type' => 'product'],
            ['sku' => 'OFFC-0003', 'name' => 'Sticky Notes 3x3',        'category' => $office,      'supplier' => $officeWorld, 'price' => 2.99,   'unit' => 'pack', 'reorder_point' => 25, 'stock' => 120, 'type' => 'product'],
            ['sku' => 'OFFC-0004', 'name' => 'Stapler Heavy Duty',      'category' => $office,      'supplier' => $officeWorld, 'price' => 12.99,  'unit' => 'pcs',  'reorder_point' => 10, 'stock' => 40,  'type' => 'product'],
            ['sku' => 'OFFC-0005', 'name' => 'Whiteboard Marker (4s)',  'category' => $office,      'supplier' => $officeWorld, 'price' => 4.99,   'unit' => 'set',  'reorder_point' => 20, 'stock' => 90,  'type' => 'product'],

            // Furniture
            ['sku' => 'FURN-0001', 'name' => 'Ergonomic Office Chair',  'category' => $furniture,   'supplier' => $furniPro,    'price' => 249.99, 'unit' => 'pcs',  'reorder_point' => 3,  'stock' => 15,  'type' => 'product'],
            ['sku' => 'FURN-0002', 'name' => 'Standing Desk 120cm',     'category' => $furniture,   'supplier' => $furniPro,    'price' => 349.99, 'unit' => 'pcs',  'reorder_point' => 2,  'stock' => 10,  'type' => 'product'],
            ['sku' => 'FURN-0003', 'name' => 'Filing Cabinet 3-Drawer', 'category' => $furniture,   'supplier' => $furniPro,    'price' => 149.99, 'unit' => 'pcs',  'reorder_point' => 3,  'stock' => 12,  'type' => 'product'],

            // Beverages
            ['sku' => 'BVRG-0001', 'name' => 'Mineral Water 500ml',     'category' => $beverages,   'supplier' => $dailyGoods,  'price' => 0.99,   'unit' => 'btl',  'reorder_point' => 50, 'stock' => 300, 'type' => 'product'],
            ['sku' => 'BVRG-0002', 'name' => 'Instant Coffee 3-in-1',   'category' => $beverages,   'supplier' => $dailyGoods,  'price' => 0.49,   'unit' => 'sachet','reorder_point' => 100,'stock' => 500, 'type' => 'product'],
            ['sku' => 'BVRG-0003', 'name' => 'Green Tea Bag (25s)',      'category' => $beverages,   'supplier' => $dailyGoods,  'price' => 3.99,   'unit' => 'box',  'reorder_point' => 20, 'stock' => 80,  'type' => 'product'],

            // Cleaning
            ['sku' => 'CLNG-0001', 'name' => 'All-Purpose Cleaner 1L',  'category' => $cleaning,    'supplier' => $dailyGoods,  'price' => 4.99,   'unit' => 'btl',  'reorder_point' => 15, 'stock' => 60,  'type' => 'product'],
            ['sku' => 'CLNG-0002', 'name' => 'Microfiber Cloth (5s)',    'category' => $cleaning,    'supplier' => $dailyGoods,  'price' => 5.99,   'unit' => 'pack', 'reorder_point' => 10, 'stock' => 50,  'type' => 'product'],
            ['sku' => 'CLNG-0003', 'name' => 'Hand Sanitizer 500ml',    'category' => $cleaning,    'supplier' => $dailyGoods,  'price' => 6.99,   'unit' => 'btl',  'reorder_point' => 20, 'stock' => 75,  'type' => 'product'],

            // Services
            ['sku' => 'SVC-0001',  'name' => 'Delivery Fee',            'category' => $office,      'supplier' => null,         'price' => 5.00,   'unit' => 'svc',  'reorder_point' => 0,  'stock' => null, 'type' => 'service'],
            ['sku' => 'SVC-0002',  'name' => 'Installation Service',    'category' => $electronics, 'supplier' => null,         'price' => 25.00,  'unit' => 'svc',  'reorder_point' => 0,  'stock' => null, 'type' => 'service'],
            ['sku' => 'SVC-0003',  'name' => 'Assembly Service',        'category' => $furniture,   'supplier' => null,         'price' => 50.00,  'unit' => 'svc',  'reorder_point' => 0,  'stock' => null, 'type' => 'service'],
        ];

        foreach ($products as $data) {
            $stockQty = $data['stock'];

            $product = Product::firstOrCreate(
                ['sku' => $data['sku']],
                [
                    'name'          => $data['name'],
                    'description'   => null,
                    'category_id'   => $data['category']?->id,
                    'supplier_id'   => $data['supplier']?->id,
                    'price'         => $data['price'],
                    'unit'          => $data['unit'],
                    'reorder_point' => $data['reorder_point'],
                    'type'          => $data['type'],
                    'is_active'     => true,
                ],
            );

            if ($data['type'] === 'product' && $stockQty !== null) {
                Stock::firstOrCreate(
                    ['product_id' => $product->id],
                    ['quantity'   => $stockQty],
                );
            }
        }
    }
}
