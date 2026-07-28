<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\StockMovementResource;
use App\Models\StockMovement;
use App\Services\StockMovementService;
use Illuminate\Http\JsonResponse;

class StockMovementController extends Controller
{
    public function __construct(private StockMovementService $stockMovementService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', StockMovement::class);

        $movements = $this->stockMovementService->paginate(
            perPage: request()->integer('per_page', 15),
            search:  request()->string('search')->toString(),
            filters: request()->only(['type', 'product_id', 'date_from', 'date_to']),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'desc')->toString(),
        );

        return StockMovementResource::collection($movements)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function show(StockMovement $stockMovement): JsonResponse
    {
        $this->authorize('view', $stockMovement);

        $stockMovement->loadMissing(['product', 'user']);

        return (new StockMovementResource($stockMovement))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }
}
