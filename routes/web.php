<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentAppController;
use Illuminate\Support\Facades\Route;

// Root route redirects to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Payment App routes
    Route::get('/payment-apps/{id}', [PaymentAppController::class, 'show'])->name('payment-apps.show');
    Route::get('/payment-apps/{id}/transactions/create', [PaymentAppController::class, 'createTransaction'])->name('transactions.create');
    Route::post('/payment-apps/{id}/transactions', [PaymentAppController::class, 'storeTransaction'])->name('transactions.store');
    
    // Day Sheet editing routes
    Route::get('/payment-apps/{id}/day-sheet/edit', [PaymentAppController::class, 'editDaySheet'])->name('day-sheets.edit');
    Route::put('/payment-apps/{id}/day-sheet', [PaymentAppController::class, 'updateDaySheet'])->name('day-sheets.update');
    Route::post('/payment-apps/{id}/day-sheet/close', [PaymentAppController::class, 'closeDay'])->name('day-sheets.close');
});
