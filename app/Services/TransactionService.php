<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    public function __construct(private StockService $stockService) {}

    public function list(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Transaction::query()
            ->with(['cashier', 'customer'])
            ->withCount('items')
            ->latest();

        if (!empty($filters['search'])) {
            $query->where('reference_number', 'like', "%{$filters['search']}%");
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        if (!empty($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        return $query->paginate($perPage);
    }

    public function summary(): array
    {
        $today      = today();
        $weekStart  = today()->startOfWeek();
        $monthStart = today()->startOfMonth();

        $base = fn () => Transaction::query()->where('status', 'completed');

        return [
            'today' => [
                'revenue' => (clone $base())->whereDate('created_at', $today)->sum('total'),
                'count'   => (clone $base())->whereDate('created_at', $today)->count(),
            ],
            'week' => [
                'revenue' => (clone $base())->where('created_at', '>=', $weekStart)->sum('total'),
                'count'   => (clone $base())->where('created_at', '>=', $weekStart)->count(),
            ],
            'month' => [
                'revenue' => (clone $base())->where('created_at', '>=', $monthStart)->sum('total'),
                'count'   => (clone $base())->where('created_at', '>=', $monthStart)->count(),
            ],
            'voided_today' => Transaction::query()
                ->where('status', 'voided')
                ->whereDate('voided_at', $today)
                ->count(),
        ];
    }

    public function complete(array $data, User $user): Transaction
    {
        return DB::transaction(function () use ($data, $user) {
            $itemRows = [];
            $products = [];
            $subtotal = 0;
            $discountTotal = 0;

            foreach ($data['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);

                $qty = (int) $itemData['quantity'];
                $unitPrice = (float) $itemData['unit_price'];
                $discountAmount = (float) ($itemData['discount_amount'] ?? 0);
                $lineTotal = max(0, ($unitPrice * $qty) - $discountAmount);

                $subtotal += $unitPrice * $qty;
                $discountTotal += $discountAmount;

                $itemRows[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'product_type' => $product->type,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $discountAmount,
                    'line_total' => $lineTotal,
                ];

                $products[] = $product;
            }

            $total = $subtotal - $discountTotal;

            $ref = 'TXN-' . now()->format('Ymd') . '-' . str_pad(
                Transaction::whereDate('created_at', today())->count() + 1,
                4,
                '0',
                STR_PAD_LEFT
            );

            $transaction = Transaction::create([
                'reference_number' => $ref,
                'cashier_id' => $user->id,
                'subtotal' => $subtotal,
                'discount_total' => $discountTotal,
                'total' => $total,
                'payment_method' => $data['payment_method'],
                'amount_tendered' => $data['amount_tendered'] ?? null,
                'change_amount' => isset($data['amount_tendered'])
                    ? max(0.0, (float) $data['amount_tendered'] - $total)
                    : null,
                'payments' => $data['payments'] ?? null,
                'status' => 'completed',
            ]);

            $transaction->items()->createMany($itemRows);

            foreach ($itemRows as $index => $itemRow) {
                if ($itemRow['product_type'] === 'product') {
                    $this->stockService->adjust($products[$index], [
                        'type' => 'out',
                        'quantity' => $itemRow['quantity'],
                        'reason' => "POS Sale - {$ref}",
                        'reference_number' => $ref,
                        'date' => today()->toDateString(),
                    ], $user);
                }
            }

            return $transaction->load(['cashier', 'items.product']);
        });
    }

    public function void(Transaction $transaction, User $user, ?string $reason): Transaction
    {
        if ($transaction->status === 'voided') {
            throw new BusinessException('Transaction is already voided.');
        }

        return DB::transaction(function () use ($transaction, $user, $reason) {
            $transaction->update([
                'status' => 'voided',
                'voided_at' => now(),
                'void_reason' => $reason,
            ]);

            $transaction->load('items.product');

            foreach ($transaction->items as $item) {
                if ($item->product_type === 'product' && $item->product !== null) {
                    $this->stockService->adjust($item->product, [
                        'type' => 'in',
                        'quantity' => $item->quantity,
                        'reason' => "POS Void - {$transaction->reference_number}",
                        'reference_number' => $transaction->reference_number,
                        'date' => today()->toDateString(),
                    ], $user);
                }
            }

            return $transaction->fresh(['cashier', 'items.product']);
        });
    }
}
