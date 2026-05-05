<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreProductLotRequest;
use App\Http\Requests\V1\UpdateProductLotRequest;
use App\Http\Resources\V1\ProductLotResource;
use App\Models\Product;
use App\Models\ProductLot;
use Illuminate\Http\JsonResponse;

class ProductLotController extends Controller
{
    public function index(Product $product): JsonResponse
    {
        $this->authorize('viewAny', ProductLot::class);

        $search = trim(request()->string('search')->toString());

        $lots = $product->lots()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('lot_number', 'like', "%{$search}%")
                        ->orWhere('expiry_date', 'like', "%{$search}%");
                });
            })
            ->orderByRaw('expiry_date IS NULL')
            ->orderBy('expiry_date')
            ->get();

        return ProductLotResource::collection($lots)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function store(StoreProductLotRequest $request, Product $product): JsonResponse
    {
        $this->authorize('create', ProductLot::class);

        $lot = $product->lots()->create($request->validated());

        return (new ProductLotResource($lot))
            ->additional(['status' => true, 'message' => 'Lot created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateProductLotRequest $request, Product $product, ProductLot $lot): JsonResponse
    {
        $this->authorize('update', $lot);

        $lot->update($request->validated());

        return (new ProductLotResource($lot->fresh()))
            ->additional(['status' => true, 'message' => 'Lot updated successfully.'])
            ->response();
    }

    public function destroy(Product $product, ProductLot $lot): JsonResponse
    {
        $this->authorize('delete', $lot);

        $lot->delete();

        return $this->deleted('Lot deleted successfully.');
    }
}
