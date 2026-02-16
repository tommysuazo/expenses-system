<?php

use Illuminate\Support\Facades\Route;

Route::get('/expense-categories', [\App\Http\Controllers\ExpenseCategoryController::class, 'index']);

Route::prefix('expenses')->group(function () {
    Route::get('/', [\App\Http\Controllers\ExpenseController::class, 'index']);
    Route::post('/', [\App\Http\Controllers\ExpenseController::class, 'store']);
});
