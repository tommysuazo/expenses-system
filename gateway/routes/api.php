<?php

use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
        Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
    });

    Route::get('expense-categories', [App\Http\Controllers\ExpenseCategoryController::class, 'index']);

    Route::middleware(['auth.gateway', 'role.gateway'])->prefix('expenses')->group(function () {
        Route::get('/', [App\Http\Controllers\ExpenseController::class, 'index']);
        Route::post('/', [App\Http\Controllers\ExpenseController::class, 'store']);
    });
});
