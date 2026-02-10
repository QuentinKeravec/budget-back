<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use App\Http\Resources\TransactionTypeResource;

class TransactionTypeController extends Controller
{
    public function index()
    {
        $transaction_types = TransactionType::orderBy('label', 'asc')->get();

        return TransactionTypeResource::collection($transaction_types);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
        ]);

        $transaction_type = TransactionType::create($validated);

        return new TransactionTypeResource($transaction_type);
    }

    public function destroy(TransactionType $transaction_type)
    {
        $transaction_type->delete();

        return response()->json(['message' => 'Type supprimé']);
    }

    public function update(Request $request, TransactionType $transaction_type)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
        ]);

        $transaction_type->update($validated);

        return new TransactionTypeResource($transaction_type);
    }

    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:transaction_types,id',
        ]);

        TransactionType::whereIn('id', $validated['ids'])->delete();

        return response()->json(['message' => 'Types supprimés avec succès']);
    }
}
