<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransactionTypeController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function() {
  Route::apiResource('accounts', AccountController::class);
  Route::apiResource('transactions', TransactionController::class);
  Route::get('/accounts/{account}/transactions', [TransactionController::class, 'index']);
  Route::apiResource('transaction_types', TransactionTypeController::class);
  Route::post('/transaction_types/bulk-delete', [TransactionTypeController::class, 'bulkDelete']);
  /*Route::get('/accounts', [AccountController::class, 'index']);
  Route::post('/accounts', [AccountController::class, 'store']);*/
});




