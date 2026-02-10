<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\TransactionResource;


class TransactionController extends Controller
{
    public function index(Account $account, Request $request)
    {
        if (!$account->users->contains(auth()->id())) {
            abort(403);
        }

        $transactions = Transaction::query()
                ->where(function ($query) use ($account) {
                    $query->where('from_account_id', $account->id)
                          ->orWhere('to_account_id', $account->id);
                })
                ->with('transactionType')
                ->when($request->typeId, function ($query, $typeId) {
                    $query->where('transaction_type_id', $typeId);
                })
                ->when($request->month, function ($query, $month) {
                    $query->where('date', 'like', $month . '%');
                })
                ->when($request->search, function ($query, $search) {
                    $query->where('label', 'like', "%{$search}%");
                })
                ->orderBy('date', 'desc')
                ->get();

        return TransactionResource::collection($transactions)->additional([
            'meta' => [
                'account_title' => $account->title,
                'account_id' => $account->id,
                'balance' => $account->balance,
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'from_account_id' => 'nullable|exists:accounts,id',
            'to_account_id' => 'nullable|exists:accounts,id',
            'description' => 'nullable|string|max:255',
            'date' => 'required|date',
            'transaction_type_id' => 'required|exists:transaction_types,id',
        ]);

        if (empty($validated['from_account_id']) && empty($validated['to_account_id'])) {
            return response()->json([
                'errors' => [
                    'accounts' => ['Un compte source ou destination est requis.']
                ],
                'message' => 'Données invalides.'
            ], 422);
        }

        $transaction = DB::transaction(function () use ($validated) {
            $newTransaction = Transaction::create($validated);

            // argent qui sort
            if (!empty($validated['from_account_id'])) {
                Account::where('id', $validated['from_account_id'])
                    ->decrement('balance', $validated['amount']);
            }

            // argent qui rentre
            if (!empty($validated['to_account_id'])) {
                Account::where('id', $validated['to_account_id'])
                    ->increment('balance', $validated['amount']);
            }

            return $newTransaction;
        });

        return new TransactionResource($transaction);
    }
}
