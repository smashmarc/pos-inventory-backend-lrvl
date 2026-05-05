<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\AdjustStockRequest;
use App\Http\Resources\V1\StockResource;
use App\Models\Product;
use App\Models\Stock;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;

class StockController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function show(Product $product): JsonResponse
    {
        $this->authorize('viewAny', Stock::class);

        $stock = $this->stockService->getForProduct($product);

        return (new StockResource($stock))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function adjust(AdjustStockRequest $request, Product $product): JsonResponse
    {
        $stock = $this->stockService->getForProduct($product);

        $this->authorize('adjust', $stock);

        $stock = $this->stockService->adjust($product, $request->validated(), $request->user());

        return (new StockResource($stock))
            ->additional(['status' => true, 'message' => 'Stock adjusted successfully.'])
            ->response();
    }
}
