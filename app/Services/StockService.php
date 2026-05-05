<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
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
     * - in:         add quantity to stock
     * - out:        subtract quantity from stock (throws if result < 0)
     * - adjustment: set stock to the given absolute quantity (delta recorded in movement)
     */
    public function adjust(Product $product, array $data, User $user): Stock
    {
        return DB::transaction(function () use ($product, $data, $user) {
            $stock = Stock::lockForUpdate()->firstOrCreate(
                ['product_id' => $product->id],
                ['quantity' => 0]
            );

            $delta = match ($data['type']) {
                'in' => $data['quantity'],
                'out' => -$data['quantity'],
                'adjustment' => $data['quantity'] - $stock->quantity,
            };

            $newQuantity = $stock->quantity + $delta;

            if ($newQuantity < 0) {
                throw new InsufficientStockException(
                    "Insufficient stock. Current: {$stock->quantity}, requested out: {$data['quantity']}."
                );
            }

            $stock->update(['quantity' => $newQuantity]);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'type' => $data['type'],
                'quantity' => $delta,
                'reason' => $data['reason'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'date' => $data['date'],
            ]);

            return $stock->refresh();
        });
    }
}
