<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\AuthController::class, 'home']);

Route::middleware('web.guest')->group(function () {
    Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister']);
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin']);
});

Route::middleware('web.auth')->group(function () {
    Route::get('/expenses', [App\Http\Controllers\ExpenseController::class, 'showList']);
    Route::get('/expenses/create', [App\Http\Controllers\ExpenseController::class, 'showCreate']);
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout']);
});
