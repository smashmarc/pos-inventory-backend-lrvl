<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreCustomerRequest;
use App\Http\Requests\V1\UpdateCustomerRequest;
use App\Http\Resources\V1\CustomerResource;
use App\Http\Resources\V1\TransactionResource;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    public function __construct(private CustomerService $customerService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Customer::class);

        $customers = $this->customerService->paginate(
            perPage: request()->integer('per_page', 15),
            search:  request()->string('search')->toString(),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'desc')->toString(),
        );

        return CustomerResource::collection($customers)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $this->authorize('create', Customer::class);

        $customer = $this->customerService->create($request->validated());

        return (new CustomerResource($customer))
            ->additional(['status' => true, 'message' => 'Customer created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Customer $customer): JsonResponse
    {
        $this->authorize('view', $customer);

        return (new CustomerResource($customer))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): JsonResponse
    {
        $this->authorize('update', $customer);

        $customer = $this->customerService->update($customer, $request->validated());

        return (new CustomerResource($customer))
            ->additional(['status' => true, 'message' => 'Customer updated successfully.'])
            ->response();
    }

    public function destroy(Customer $customer): JsonResponse
    {
        $this->authorize('delete', $customer);

        $this->customerService->delete($customer);

        return $this->deleted('Customer deleted successfully.');
    }

    public function transactions(Customer $customer): JsonResponse
    {
        $this->authorize('view', $customer);

        $transactions = $this->customerService->transactions($customer, request()->integer('per_page', 15));

        return TransactionResource::collection($transactions)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }
}
