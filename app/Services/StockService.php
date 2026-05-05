<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\ProductLot;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function getForProduct(Product $product): Stock
    {
        return Stock::firstOrCreate(
            ['product_id' => $product->id],
            ['quantity' => 0]
        );
    }

    /**
     * Adjust stock for a product.
     *
     * - in:         add quantity (lot-tracked: upsert lot, increment lot qty)
     * - out:        subtract quantity (lot-tracked: decrement specific lot qty)
     * - adjustment: set absolute quantity (lot-tracked: set lot to value, recalc master from lot sum)
     */
    public function adjust(Product $product, array $data, User $user): Stock
    {
        return DB::transaction(function () use ($product, $data, $user) {
            $stock = Stock::lockForUpdate()->firstOrCreate(
                ['product_id' => $product->id],
                ['quantity' => 0]
            );

            if ($product->has_lots && empty($data['lot_number'])) {
                throw new BusinessException("Lot number is required for lot-tracked product \"{$product->name}\".");
            }

            $oldQty = $stock->quantity;

            $delta = match ($data['type']) {
                'in'         => $data['quantity'],
                'out'        => -$data['quantity'],
                'adjustment' => $data['quantity'] - $stock->quantity,
            };

            $newQuantity = $stock->quantity + $delta;

            if ($newQuantity < 0) {
                throw new InsufficientStockException(
                    "Insufficient stock. Current: {$stock->quantity}, requested out: {$data['quantity']}."
                );
            }

            if ($product->has_lots) {
                $lot = ProductLot::firstOrNew([
                    'product_id' => $product->id,
                    'lot_number' => $data['lot_number'],
                ]);

                if (!empty($data['expiry_date'])) {
                    $lot->expiry_date = $data['expiry_date'];
                }

                if ($data['type'] === 'in') {
                    $lot->quantity = ($lot->quantity ?? 0) + $data['quantity'];
                } elseif ($data['type'] === 'out') {
                    $lotQty = $lot->quantity ?? 0;
                    if ($data['quantity'] > $lotQty) {
                        throw new InsufficientStockException(
                            "Insufficient quantity in lot \"{$data['lot_number']}\". Available: {$lotQty}, requested: {$data['quantity']}."
                        );
                    }
                    $lot->quantity = $lotQty - $data['quantity'];
                } else {
                    $lot->quantity = (int) $data['quantity'];
                }

                $lot->save();

                if ($data['type'] === 'adjustment') {
                    $newQuantity = (int) ProductLot::where('product_id', $product->id)->sum('quantity');
                    $delta = $newQuantity - $oldQty;
                }
            }

            $stock->update(['quantity' => $newQuantity]);

            StockMovement::create([
                'product_id'       => $product->id,
                'user_id'          => $user->id,
                'type'             => $data['type'],
                'quantity'         => $delta,
                'reason'           => $data['reason'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'date'             => $data['date'],
            ]);

            return $stock->refresh();
        });
    }
}
