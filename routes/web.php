<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Route pour la connexion
Route::post('/login', [LoginController::class, 'login']);

// Route pour la déconnexion
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/sanctum/csrf-cookie', function () {
    return response()->noContent();
});
