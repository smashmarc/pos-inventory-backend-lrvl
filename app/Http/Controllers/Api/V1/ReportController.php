<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ProductResource;
use App\Http\Resources\V1\StockMovementResource;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function lowStock(): JsonResponse
    {
        $this->authorize('view', Report::class);

        $products = $this->reportService->lowStock();

        return response()->json([
            'status' => true,
            'message' => '',
            'data' => ProductResource::collection($products),
        ]);
    }

    public function stockMovements(): JsonResponse
    {
        $this->authorize('view', Report::class);

        $movements = $this->reportService->stockMovements(
            request()->only(['product_id', 'type', 'date_from', 'date_to']),
            request()->integer('per_page', 15)
        );

        return StockMovementResource::collection($movements)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function valuation(): JsonResponse
    {
        $this->authorize('view', Report::class);

        return response()->json([
            'status' => true,
            'message' => '',
            'data' => $this->reportService->valuation(),
        ]);
    }

    public function export(string $report): JsonResponse
    {
        $this->authorize('export', Report::class);

        // CSV/PDF export implementation goes here
        return response()->json([
            'status' => false,
            'message' => 'Export not yet implemented.',
            'data' => null,
        ], 501);
    }
}
