<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StorePosTransactionRequest;
use App\Http\Requests\V1\VoidTransactionRequest;
use App\Http\Resources\V1\TransactionResource;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;

class TransactionController extends Controller
{
    public function __construct(private TransactionService $transactionService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Transaction::class);

        $transactions = $this->transactionService->paginate(
            perPage: request()->integer('per_page', 15),
            search:  request()->string('search')->toString(),
            filters: request()->only(['status', 'payment_method', 'date_from', 'date_to', 'customer_id']),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'desc')->toString(),
        );

        return TransactionResource::collection($transactions)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function summary(): JsonResponse
    {
        $this->authorize('viewAny', Transaction::class);

        return response()->json([
            'status'  => true,
            'message' => '',
            'data'    => $this->transactionService->summary(),
        ]);
    }

    public function store(StorePosTransactionRequest $request): JsonResponse
    {
        $this->authorize('create', Transaction::class);

        $transaction = $this->transactionService->complete($request->validated(), $request->user());

        return (new TransactionResource($transaction))
            ->additional(['status' => true, 'message' => 'Transaction completed successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Transaction $transaction): JsonResponse
    {
        $this->authorize('view', $transaction);

        $transaction->loadMissing(['cashier', 'items.product']);

        return (new TransactionResource($transaction))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function void(VoidTransactionRequest $request, Transaction $transaction): JsonResponse
    {
        $this->authorize('void', $transaction);

        $transaction = $this->transactionService->void(
            $transaction,
            $request->user(),
            $request->validated()['void_reason'] ?? null
        );

        return (new TransactionResource($transaction))
            ->additional(['status' => true, 'message' => 'Transaction voided successfully.'])
            ->response();
    }
}
