<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreSupplierRequest;
use App\Http\Requests\V1\UpdateSupplierRequest;
use App\Http\Resources\V1\SupplierResource;
use App\Models\Supplier;
use App\Services\SupplierService;
use Illuminate\Http\JsonResponse;

class SupplierController extends Controller
{
    public function __construct(private SupplierService $supplierService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Supplier::class);

        $suppliers = $this->supplierService->paginate(
            perPage: request()->integer('per_page', 15),
            search:  request()->string('search')->toString(),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'desc')->toString(),
        );

        return SupplierResource::collection($suppliers)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $this->authorize('create', Supplier::class);

        $supplier = $this->supplierService->create($request->validated());

        return (new SupplierResource($supplier))
            ->additional(['status' => true, 'message' => 'Supplier created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Supplier $supplier): JsonResponse
    {
        $this->authorize('view', $supplier);

        return (new SupplierResource($supplier))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier): JsonResponse
    {
        $this->authorize('update', $supplier);

        $supplier = $this->supplierService->update($supplier, $request->validated());

        return (new SupplierResource($supplier))
            ->additional(['status' => true, 'message' => 'Supplier updated successfully.'])
            ->response();
    }

    public function destroy(Supplier $supplier): JsonResponse
    {
        $this->authorize('delete', $supplier);

        $this->supplierService->delete($supplier);

        return $this->deleted('Supplier deleted successfully.');
    }
}
