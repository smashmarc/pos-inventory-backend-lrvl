<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\ApprovePurchaseOrderRequest;
use App\Http\Requests\V1\ConfirmSupplierRequest;
use App\Http\Requests\V1\ReceivePurchaseOrderRequest;
use App\Http\Requests\V1\StorePurchaseOrderRequest;
use App\Http\Requests\V1\UpdatePurchaseOrderRequest;
use App\Http\Resources\V1\PurchaseOrderResource;
use App\Models\PurchaseOrder;
use App\Services\PurchaseOrderService;
use Illuminate\Http\JsonResponse;


class PurchaseOrderController extends Controller
{
    public function __construct(private PurchaseOrderService $purchaseOrderService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', PurchaseOrder::class);

        $purchaseOrders = $this->purchaseOrderService->paginate(
            perPage: request()->integer('per_page', 15),
            search:  request()->string('search')->toString(),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'desc')->toString(),
        );

        return PurchaseOrderResource::collection($purchaseOrders)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function store(StorePurchaseOrderRequest $request): JsonResponse
    {
        $this->authorize('create', PurchaseOrder::class);

        $purchaseOrder = $this->purchaseOrderService->create($request->validated());

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => 'Purchase order created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('view', $purchaseOrder);

        $purchaseOrder->loadMissing(['supplier', 'items.product']);

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function update(UpdatePurchaseOrderRequest $request, PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('update', $purchaseOrder);

        $purchaseOrder = $this->purchaseOrderService->update($purchaseOrder, $request->validated());

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => 'Purchase order updated successfully.'])
            ->response();
    }

    public function destroy(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('delete', $purchaseOrder);

        $this->purchaseOrderService->delete($purchaseOrder);

        return $this->deleted('Purchase order deleted successfully.');
    }

    public function submitForApproval(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('submitForApproval', $purchaseOrder);

        $purchaseOrder = $this->purchaseOrderService->submitForApproval($purchaseOrder);

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => 'Purchase order submitted for approval.'])
            ->response();
    }

    public function approve(ApprovePurchaseOrderRequest $request, PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('approve', $purchaseOrder);

        $purchaseOrder = $this->purchaseOrderService->approve($purchaseOrder, $request->validated());

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => 'Purchase order approved and marked as sent.'])
            ->response();
    }

    public function send(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('send', $purchaseOrder);

        $purchaseOrder = $this->purchaseOrderService->send($purchaseOrder);

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => 'Purchase order marked as sent.'])
            ->response();
    }

    public function cancel(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('cancel', $purchaseOrder);

        $purchaseOrder = $this->purchaseOrderService->cancel($purchaseOrder);

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => 'Purchase order cancelled.'])
            ->response();
    }

    public function confirmSupplier(ConfirmSupplierRequest $request, PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('confirmSupplier', $purchaseOrder);

        $purchaseOrder = $this->purchaseOrderService->confirmSupplier($purchaseOrder, $request->validated());

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => 'Supplier acknowledgment logged.'])
            ->response();
    }

    public function receive(ReceivePurchaseOrderRequest $request, PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('receive', $purchaseOrder);

        $purchaseOrder = $this->purchaseOrderService->receive(
            $purchaseOrder,
            $request->validated('items'),
            $request->user(),
        );

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => 'Goods received. Stock updated.'])
            ->response();
    }

    public function close(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('close', $purchaseOrder);

        $purchaseOrder = $this->purchaseOrderService->close($purchaseOrder);

        return (new PurchaseOrderResource($purchaseOrder))
            ->additional(['status' => true, 'message' => 'Purchase order closed.'])
            ->response();
    }
}
