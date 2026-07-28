<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $cashier  = User::where('email', 'staff@inventory.com')->first();
        $cashier2 = User::where('email', 'staff2@inventory.com')->first();

        $alice   = Customer::where('email', 'alice.reyes@example.com')->first();
        $bob     = Customer::where('email', 'bob.tan@example.com')->first();
        $carla   = Customer::where('email', 'carla.m@example.com')->first();
        $daniel  = Customer::where('email', 'daniel.park@example.com')->first();

        $mouse    = Product::where('sku', 'ELEC-0002')->first();
        $keyboard = Product::where('sku', 'ELEC-0003')->first();
        $hdmi     = Product::where('sku', 'ELEC-0005')->first();
        $paper    = Product::where('sku', 'OFFC-0001')->first();
        $pen      = Product::where('sku', 'OFFC-0002')->first();
        $sticky   = Product::where('sku', 'OFFC-0003')->first();
        $water    = Product::where('sku', 'BVRG-0001')->first();
        $coffee   = Product::where('sku', 'BVRG-0002')->first();
        $delivery = Product::where('sku', 'SVC-0001')->first();
        $install  = Product::where('sku', 'SVC-0002')->first();

        $transactions = [
            [
                'reference_number' => 'TXN-2026-0001',
                'cashier'          => $cashier,
                'customer'         => $alice,
                'payment_method'   => 'cash',
                'amount_tendered'  => 60.00,
                'status'           => 'completed',
                'voided_at'        => null,
                'void_reason'      => null,
                'items'            => [
                    $this->item($mouse,    2, 19.99),
                    $this->item($hdmi,     1, 9.99),
                    $this->item($delivery, 1, 5.00),
                ],
            ],
            [
                'reference_number' => 'TXN-2026-0002',
                'cashier'          => $cashier,
                'customer'         => $bob,
                'payment_method'   => 'card',
                'amount_tendered'  => null,
                'status'           => 'completed',
                'voided_at'        => null,
                'void_reason'      => null,
                'items'            => [
                    $this->item($keyboard, 1, 89.99),
                    $this->item($mouse,    1, 19.99),
                    $this->item($install,  1, 25.00),
                ],
            ],
            [
                'reference_number' => 'TXN-2026-0003',
                'cashier'          => $cashier2,
                'customer'         => $carla,
                'payment_method'   => 'cash',
                'amount_tendered'  => 30.00,
                'status'           => 'completed',
                'voided_at'        => null,
                'void_reason'      => null,
                'items'            => [
                    $this->item($paper,  3, 6.99),
                    $this->item($pen,    2, 3.49),
                    $this->item($sticky, 2, 2.99),
                ],
            ],
            [
                'reference_number' => 'TXN-2026-0004',
                'cashier'          => $cashier2,
                'customer'         => $daniel,
                'payment_method'   => 'ewallet',
                'amount_tendered'  => null,
                'status'           => 'completed',
                'voided_at'        => null,
                'void_reason'      => null,
                'items'            => [
                    $this->item($paper,  10, 6.99, 0.50),
                    $this->item($pen,    5,  3.49),
                    $this->item($sticky, 5,  2.99),
                ],
            ],
            [
                'reference_number' => 'TXN-2026-0005',
                'cashier'          => $cashier,
                'customer'         => null,
                'payment_method'   => 'cash',
                'amount_tendered'  => 5.00,
                'status'           => 'completed',
                'voided_at'        => null,
                'void_reason'      => null,
                'items'            => [
                    $this->item($water,  3, 0.99),
                    $this->item($coffee, 2, 0.49),
                ],
            ],
            [
                'reference_number' => 'TXN-2026-0006',
                'cashier'          => $cashier,
                'customer'         => $alice,
                'payment_method'   => 'card',
                'amount_tendered'  => null,
                'status'           => 'voided',
                'voided_at'        => '2026-05-10 14:30:00',
                'void_reason'      => 'Customer changed mind — wrong item ordered',
                'items'            => [
                    $this->item($keyboard, 1, 89.99),
                ],
            ],
        ];

        foreach ($transactions as $data) {
            $subtotal      = collect($data['items'])->sum('line_total');
            $discountTotal = collect($data['items'])->sum('discount_amount');
            $total         = $subtotal - $discountTotal;
            $change        = $data['amount_tendered'] ? max(0, $data['amount_tendered'] - $total) : null;

            $txn = Transaction::firstOrCreate(
                ['reference_number' => $data['reference_number']],
                [
                    'cashier_id'      => $data['cashier']?->id,
                    'customer_id'     => $data['customer']?->id,
                    'subtotal'        => $subtotal,
                    'discount_total'  => $discountTotal,
                    'total'           => $total,
                    'payment_method'  => $data['payment_method'],
                    'amount_tendered' => $data['amount_tendered'],
                    'change_amount'   => $change,
                    'payments'        => null,
                    'status'          => $data['status'],
                    'voided_at'       => $data['voided_at'],
                    'void_reason'     => $data['void_reason'],
                ],
            );

            foreach ($data['items'] as $item) {
                TransactionItem::firstOrCreate(
                    ['transaction_id' => $txn->id, 'product_id' => $item['product']?->id],
                    [
                        'product_name'    => $item['product']?->name,
                        'product_sku'     => $item['product']?->sku,
                        'product_type'    => $item['product']?->type,
                        'quantity'        => $item['quantity'],
                        'unit_price'      => $item['unit_price'],
                        'discount_amount' => $item['discount_amount'],
                        'line_total'      => $item['line_total'],
                    ],
                );
            }
        }
    }

    private function item(
        ?Product $product,
        int $quantity,
        float $unitPrice,
        float $discountPerUnit = 0.0,
    ): array {
        $discountAmount = round($discountPerUnit * $quantity, 2);
        $lineTotal      = round(($unitPrice * $quantity) - $discountAmount, 2);

        return [
            'product'         => $product,
            'quantity'        => $quantity,
            'unit_price'      => $unitPrice,
            'discount_amount' => $discountAmount,
            'line_total'      => $lineTotal,
        ];
    }
}
