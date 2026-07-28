<?php

namespace App\Services;

use App\Models\StockMovement;

class StockMovementService extends BaseService
{
    protected array  $searchable  = ['reference_number', 'reason', 'product.name', 'product.sku', 'user.name'];
    protected array  $filterable  = ['type', 'product_id'];
    protected array  $sortable    = ['date', 'created_at', 'updated_at'];
    protected array  $defaultWith = ['product', 'user'];
    protected string $dateColumn  = 'date';

    protected function model(): string
    {
        return StockMovement::class;
    }
}
