<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class PurchaseOrderSeeder extends Seeder
{
    public function run(): void
    {
        $techSource  = Supplier::where('name', 'TechSource Inc.')->first();
        $officeWorld = Supplier::where('name', 'OfficeWorld Co.')->first();
        $furniPro    = Supplier::where('name', 'FurniPro Ltd.')->first();
        $dailyGoods  = Supplier::where('name', 'DailyGoods Dist.')->first();
        $manager     = User::where('email', 'manager@inventory.com')->first();

        $orders = [
            [
                'po_number'              => 'PO-2026-0001',
                'supplier'               => $techSource,
                'status'                 => 'closed',
                'expected_delivery_date' => '2026-01-15',
                'notes'                  => 'Q1 electronics restock',
                'approved_at'            => '2026-01-05 09:00:00',
                'supplier_confirmed_at'  => '2026-01-06 10:00:00',
                'closed_at'              => '2026-01-20 14:00:00',
                'items'                  => [
                    ['sku' => 'ELEC-0001', 'quantity' => 50,  'unit_cost' => 18.00, 'received_quantity' => 50],
                    ['sku' => 'ELEC-0002', 'quantity' => 100, 'unit_cost' => 12.00, 'received_quantity' => 100],
                    ['sku' => 'ELEC-0003', 'quantity' => 30,  'unit_cost' => 55.00, 'received_quantity' => 30],
                ],
            ],
            [
                'po_number'              => 'PO-2026-0002',
                'supplier'               => $officeWorld,
                'status'                 => 'received',
                'expected_delivery_date' => '2026-02-10',
                'notes'                  => 'Office supplies restock',
                'approved_at'            => '2026-02-01 08:30:00',
                'supplier_confirmed_at'  => '2026-02-02 09:00:00',
                'closed_at'              => null,
                'items'                  => [
                    ['sku' => 'OFFC-0001', 'quantity' => 200, 'unit_cost' => 4.50, 'received_quantity' => 200],
                    ['sku' => 'OFFC-0002', 'quantity' => 150, 'unit_cost' => 2.00, 'received_quantity' => 150],
                    ['sku' => 'OFFC-0003', 'quantity' => 100, 'unit_cost' => 1.80, 'received_quantity' => 90],
                ],
            ],
            [
                'po_number'              => 'PO-2026-0003',
                'supplier'               => $furniPro,
                'status'                 => 'sent',
                'expected_delivery_date' => '2026-07-15',
                'notes'                  => 'Mid-year furniture order',
                'approved_at'            => '2026-06-10 11:00:00',
                'supplier_confirmed_at'  => null,
                'closed_at'              => null,
                'items'                  => [
                    ['sku' => 'FURN-0001', 'quantity' => 10, 'unit_cost' => 160.00, 'received_quantity' => 0],
                    ['sku' => 'FURN-0002', 'quantity' => 5,  'unit_cost' => 220.00, 'received_quantity' => 0],
                ],
            ],
            [
                'po_number'              => 'PO-2026-0004',
                'supplier'               => $dailyGoods,
                'status'                 => 'pending_approval',
                'expected_delivery_date' => '2026-07-01',
                'notes'                  => 'Beverages and cleaning restock',
                'approved_at'            => null,
                'supplier_confirmed_at'  => null,
                'closed_at'              => null,
                'items'                  => [
                    ['sku' => 'BVRG-0001', 'quantity' => 300, 'unit_cost' => 0.50, 'received_quantity' => 0],
                    ['sku' => 'BVRG-0002', 'quantity' => 500, 'unit_cost' => 0.25, 'received_quantity' => 0],
                    ['sku' => 'CLNG-0001', 'quantity' => 60,  'unit_cost' => 3.00, 'received_quantity' => 0],
                    ['sku' => 'CLNG-0002', 'quantity' => 50,  'unit_cost' => 3.50, 'received_quantity' => 0],
                ],
            ],
            [
                'po_number'              => 'PO-2026-0005',
                'supplier'               => $techSource,
                'status'                 => 'draft',
                'expected_delivery_date' => '2026-08-01',
                'notes'                  => 'Q3 electronics draft',
                'approved_at'            => null,
                'supplier_confirmed_at'  => null,
                'closed_at'              => null,
                'items'                  => [
                    ['sku' => 'ELEC-0004', 'quantity' => 20, 'unit_cost' => 130.00, 'received_quantity' => 0],
                    ['sku' => 'ELEC-0005', 'quantity' => 100, 'unit_cost' => 6.00,  'received_quantity' => 0],
                ],
            ],
            [
                'po_number'              => 'PO-2026-0006',
                'supplier'               => $officeWorld,
                'status'                 => 'cancelled',
                'expected_delivery_date' => '2026-03-20',
                'notes'                  => 'Cancelled — duplicate order',
                'approved_at'            => null,
                'supplier_confirmed_at'  => null,
                'closed_at'              => null,
                'items'                  => [
                    ['sku' => 'OFFC-0004', 'quantity' => 20, 'unit_cost' => 8.00, 'received_quantity' => 0],
                    ['sku' => 'OFFC-0005', 'quantity' => 50, 'unit_cost' => 3.00, 'received_quantity' => 0],
                ],
            ],
        ];

        foreach ($orders as $data) {
            $po = PurchaseOrder::firstOrCreate(
                ['po_number' => $data['po_number']],
                [
                    'supplier_id'            => $data['supplier']?->id,
                    'status'                 => $data['status'],
                    'notes'                  => $data['notes'],
                    'expected_delivery_date' => $data['expected_delivery_date'],
                    'approved_at'            => $data['approved_at'],
                    'supplier_confirmed_at'  => $data['supplier_confirmed_at'],
                    'closed_at'              => $data['closed_at'],
                ],
            );

            foreach ($data['items'] as $item) {
                $product = Product::where('sku', $item['sku'])->first();

                if (! $product) {
                    continue;
                }

                PurchaseOrderItem::firstOrCreate(
                    ['purchase_order_id' => $po->id, 'product_id' => $product->id],
                    [
                        'quantity'          => $item['quantity'],
                        'unit_cost'         => $item['unit_cost'],
                        'received_quantity' => $item['received_quantity'],
                    ],
                );
            }
        }
    }
}
