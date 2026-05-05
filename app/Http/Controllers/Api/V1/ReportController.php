<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\BusinessException;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ProductLotResource;
use App\Http\Resources\V1\ProductResource;
use App\Http\Resources\V1\StockMovementResource;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function lowStock(): JsonResponse
    {
        $this->authorize('view', Report::class);

        $products = $this->reportService->lowStock();

        return response()->json([
            'status'  => true,
            'message' => '',
            'data'    => ProductResource::collection($products),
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
            'status'  => true,
            'message' => '',
            'data'    => $this->reportService->valuation(),
        ]);
    }

    public function expiringLots(): JsonResponse
    {
        $this->authorize('view', Report::class);

        $days = request()->integer('days', 30);
        $lots = $this->reportService->expiringLots($days);

        return ProductLotResource::collection($lots)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function export(Request $request, string $report): StreamedResponse
    {
        $this->authorize('export', Report::class);

        $valid = ['low-stock', 'stock-movements', 'valuation', 'expiring-lots'];

        if (!in_array($report, $valid)) {
            throw new BusinessException("Unknown report '{$report}'.");
        }

        $filename = $report . '-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($report, $request) {
            $out = fopen('php://output', 'w');

            match ($report) {
                'low-stock'       => $this->csvLowStock($out),
                'stock-movements' => $this->csvStockMovements($out, $request),
                'valuation'       => $this->csvValuation($out),
                'expiring-lots'   => $this->csvExpiringLots($out, $request),
            };

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function csvLowStock($out): void
    {
        fputcsv($out, ['SKU', 'Name', 'Category', 'Current Stock', 'Reorder Point', 'Shortage']);

        foreach ($this->reportService->lowStock() as $product) {
            fputcsv($out, [
                $product->sku,
                $product->name,
                $product->category?->name ?? '',
                $product->stock?->quantity ?? 0,
                $product->reorder_point ?? 0,
                ($product->reorder_point ?? 0) - ($product->stock?->quantity ?? 0),
            ]);
        }
    }

    private function csvStockMovements($out, Request $request): void
    {
        fputcsv($out, ['Date', 'Product', 'SKU', 'Type', 'Quantity', 'Reference #', 'Reason', 'Performed By']);

        $movements = $this->reportService->stockMovements(
            $request->only(['product_id', 'type', 'date_from', 'date_to']),
            10000
        );

        foreach ($movements as $m) {
            fputcsv($out, [
                $m->date->toDateString(),
                $m->product?->name ?? '',
                $m->product?->sku  ?? '',
                $m->type,
                $m->quantity,
                $m->reference_number ?? '',
                $m->reason           ?? '',
                $m->user?->name      ?? '',
            ]);
        }
    }

    private function csvValuation($out): void
    {
        fputcsv($out, ['SKU', 'Name', 'Category', 'Unit Price', 'Quantity', 'Total Value']);

        foreach ($this->reportService->valuation() as $row) {
            fputcsv($out, [
                $row['sku'],
                $row['name'],
                $row['category'] ?? '',
                number_format((float) $row['price'], 2),
                $row['quantity'],
                number_format((float) $row['total_value'], 2),
            ]);
        }
    }

    private function csvExpiringLots($out, Request $request): void
    {
        $days = $request->integer('days', 30);

        fputcsv($out, ['Lot Number', 'Product', 'SKU', 'Expiry Date', 'Days Until Expiry', 'Quantity']);

        foreach ($this->reportService->expiringLots($days) as $lot) {
            fputcsv($out, [
                $lot->lot_number,
                $lot->product?->name ?? '',
                $lot->product?->sku  ?? '',
                $lot->expiry_date->toDateString(),
                today()->diffInDays($lot->expiry_date),
                $lot->quantity,
            ]);
        }
    }
}
