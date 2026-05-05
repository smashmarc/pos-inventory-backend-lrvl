<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductLot;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;

class ReportService
{
    public function lowStock(): Collection
    {
        return Product::query()
            ->with(['stock', 'category', 'supplier'])
            ->whereHas('stock', fn ($q) => $q->whereColumn('quantity', '<=', 'products.reorder_point'))
            ->where('is_active', true)
            ->get();
    }

    public function stockMovements(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return StockMovement::query()
            ->with(['product', 'user'])
            ->when(isset($filters['product_id']), fn ($q) => $q->where('product_id', $filters['product_id']))
            ->when(isset($filters['type']), fn ($q) => $q->where('type', $filters['type']))
            ->when(isset($filters['date_from']), fn ($q) => $q->whereDate('date', '>=', $filters['date_from']))
            ->when(isset($filters['date_to']), fn ($q) => $q->whereDate('date', '<=', $filters['date_to']))
            ->latest('date')
            ->paginate($perPage);
    }

    public function valuation(): SupportCollection
    {
        return Product::query()
            ->with(['stock', 'category'])
            ->whereHas('stock')
            ->where('is_active', true)
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'category' => $product->category?->name,
                'price' => $product->price,
                'quantity' => $product->stock?->quantity ?? 0,
                'total_value' => round($product->price * ($product->stock?->quantity ?? 0), 2),
            ]);
    }

    public function expiringLots(int $days = 30): Collection
    {
        return ProductLot::query()
            ->with('product')
            ->whereHas('product', fn ($q) => $q->where('tracks_expiry', true))
            ->where('quantity', '>', 0)
            ->whereBetween('expiry_date', [today(), today()->addDays($days)])
            ->orderBy('expiry_date')
            ->get();
    }
}
