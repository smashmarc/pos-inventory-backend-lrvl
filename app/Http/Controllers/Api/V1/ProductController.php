<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreProductRequest;
use App\Http\Requests\V1\UpdateProductRequest;
use App\Http\Resources\V1\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Product::class);

        $products = $this->productService->paginate(
            perPage: request()->integer('per_page', 15),
            search:  request()->string('search')->toString(),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'desc')->toString(),
        );

        return ProductResource::collection($products)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $this->authorize('create', Product::class);

        $product = $this->productService->create($request->validated());

        return (new ProductResource($product))
            ->additional(['status' => true, 'message' => 'Product created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Product $product): JsonResponse
    {
        $this->authorize('view', $product);

        $product->loadMissing(['category', 'supplier', 'stock']);

        return (new ProductResource($product))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $this->authorize('update', $product);

        $product = $this->productService->update($product, $request->validated());

        return (new ProductResource($product))
            ->additional(['status' => true, 'message' => 'Product updated successfully.'])
            ->response();
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->authorize('delete', $product);

        $this->productService->delete($product);

        return $this->deleted('Product deleted successfully.');
    }
}
