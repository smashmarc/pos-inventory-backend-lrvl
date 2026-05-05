<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use App\Models\ProductLot;
use App\Models\PurchaseOrder;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    public function __construct(private StockService $stockService) {}

    public function list(int $perPage = 15, string $search = ''): LengthAwarePaginator
    {
        $search = trim($search);

        return PurchaseOrder::query()
            ->with(['supplier', 'items.product'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('po_number', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('supplier', fn ($sq) => $sq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('items.product', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($data) {
            $po = PurchaseOrder::create(Arr::except($data, ['items']));

            foreach ($data['items'] as $item) {
                $po->items()->create($item);
            }

            return $po->load(['supplier', 'items.product']);
        });
    }

    public function update(PurchaseOrder $purchaseOrder, array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($purchaseOrder, $data) {
            $purchaseOrder->update(Arr::except($data, ['items']));

            if (isset($data['items'])) {
                $purchaseOrder->items()->delete();
                foreach ($data['items'] as $item) {
                    $purchaseOrder->items()->create($item);
                }
            }

            return $purchaseOrder->fresh(['supplier', 'items.product']);
        });
    }

    public function delete(PurchaseOrder $purchaseOrder): void
    {
        $purchaseOrder->delete();
    }

    // ── Workflow transitions ──────────────────────────────────────────────────

    public function submitForApproval(PurchaseOrder $purchaseOrder): PurchaseOrder
    {
        if ($purchaseOrder->status !== 'draft') {
            throw new BusinessException('Only draft purchase orders can be submitted for approval.');
        }

        $purchaseOrder->update(['status' => 'pending_approval']);

        return $purchaseOrder->fresh(['supplier', 'items.product']);
    }

    public function approve(PurchaseOrder $purchaseOrder, array $data): PurchaseOrder
    {
        if ($purchaseOrder->status !== 'pending_approval') {
            throw new BusinessException('Only purchase orders pending approval can be approved.');
        }

        $purchaseOrder->update([
            'status'         => 'sent',
            'approved_at'    => now(),
            'approval_notes' => $data['approval_notes'] ?? null,
        ]);

        return $purchaseOrder->fresh(['supplier', 'items.product']);
    }

    public function send(PurchaseOrder $purchaseOrder): PurchaseOrder
    {
        if ($purchaseOrder->status !== 'draft') {
            throw new BusinessException('Only draft purchase orders can be sent directly.');
        }

        $purchaseOrder->update(['status' => 'sent']);

        return $purchaseOrder->fresh(['supplier', 'items.product']);
    }

    public function cancel(PurchaseOrder $purchaseOrder): PurchaseOrder
    {
        if (in_array($purchaseOrder->status, ['received', 'closed', 'cancelled'])) {
            throw new BusinessException('This purchase order cannot be cancelled.');
        }

        $purchaseOrder->update(['status' => 'cancelled']);

        return $purchaseOrder->fresh(['supplier', 'items.product']);
    }

    public function confirmSupplier(PurchaseOrder $purchaseOrder, array $data): PurchaseOrder
    {
        if (! in_array($purchaseOrder->status, ['sent', 'partial'])) {
            throw new BusinessException('Supplier confirmation can only be logged for sent or partially received orders.');
        }

        $purchaseOrder->update([
            'supplier_confirmed_at'            => now(),
            'supplier_confirmed_delivery_date' => $data['confirmed_delivery_date'] ?? null,
        ]);

        return $purchaseOrder->fresh(['supplier', 'items.product']);
    }

    /**
     * Receive goods — supports partial delivery and discrepancy tracking.
     *
     * $items: [['item_id' => int, 'received_quantity' => int, 'discrepancy_notes' => ?string], ...]
     */
    public function receive(PurchaseOrder $purchaseOrder, array $items, User $user): PurchaseOrder
    {
        return DB::transaction(function () use ($purchaseOrder, $items, $user) {
            $purchaseOrder->loadMissing('items.product');

            $itemMap = $purchaseOrder->items->keyBy('id');

            foreach ($items as $entry) {
                $poItem = $itemMap->get($entry['item_id'])
                    ?? throw new BusinessException("Item #{$entry['item_id']} does not belong to this purchase order.");

                $newTotal = $poItem->received_quantity + (int) $entry['received_quantity'];

                if ($newTotal > $poItem->quantity) {
                    throw new BusinessException(
                        "Received quantity for \"{$poItem->product->name}\" exceeds ordered quantity ({$poItem->quantity})."
                    );
                }

                $poItem->update([
                    'received_quantity' => $newTotal,
                    'discrepancy_notes' => $entry['discrepancy_notes'] ?? $poItem->discrepancy_notes,
                ]);

                if ((int) $entry['received_quantity'] > 0) {
                    $this->stockService->adjust($poItem->product, [
                        'type'             => 'in',
                        'quantity'         => (int) $entry['received_quantity'],
                        'reason'           => "PO #{$purchaseOrder->po_number} received",
                        'reference_number' => $purchaseOrder->po_number,
                        'date'             => now()->toDateString(),
                    ], $user);

                    $product = $poItem->product;
                    if ($product->has_lots) {
                        if (empty($entry['lot_number'])) {
                            throw new BusinessException("Lot number is required for product \"{$product->name}\".");
                        }
                        ProductLot::updateOrCreate(
                            ['product_id' => $product->id, 'lot_number' => $entry['lot_number']],
                            [
                                'expiry_date' => $entry['expiry_date'] ?? null,
                                'quantity'    => DB::raw('quantity + ' . (int) $entry['received_quantity']),
                            ]
                        );
                    }
                }
            }

            $purchaseOrder->refresh();
            $allReceived = $purchaseOrder->items->every(fn ($i) => $i->isFullyReceived());
            $anyReceived = $purchaseOrder->items->some(fn ($i) => $i->received_quantity > 0);

            $purchaseOrder->update([
                'status' => $allReceived ? 'received' : ($anyReceived ? 'partial' : $purchaseOrder->status),
            ]);

            return $purchaseOrder->fresh(['supplier', 'items.product']);
        });
    }

    public function close(PurchaseOrder $purchaseOrder): PurchaseOrder
    {
        if ($purchaseOrder->status !== 'received') {
            throw new BusinessException('Only fully received purchase orders can be closed.');
        }

        $purchaseOrder->update([
            'status'    => 'closed',
            'closed_at' => now(),
        ]);

        return $purchaseOrder->fresh(['supplier', 'items.product']);
    }
}
