<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use Illuminate\Http\JsonResponse;

class TransactionController extends Controller
{
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $transaction = $request->user()
            ->transactions()
            ->create($request->validated());

        return response()->json([
            'data' => $transaction,
        ], 201);
    }
}
