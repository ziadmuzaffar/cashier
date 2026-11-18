<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Cashier\Auth\LoginController;
use App\Http\Controllers\Cashier\DashboardController;
use App\Http\Controllers\Cashier\PosController;

// Unprotected routes for cashier
Route::get('cashier/login', [LoginController::class, 'showLoginForm'])->name('cashier.login');
Route::post('cashier/login', [LoginController::class, 'login']);

// Protected routes for cashier
Route::middleware('auth:cashier')->prefix('cashier')->name('cashier.')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('shift/open', [DashboardController::class, 'openShift'])->name('shift.open');
    Route::post('shift/close', [DashboardController::class, 'closeShift'])->name('shift.close');
    
    Route::get('pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('pos', [PosController::class, 'store'])->name('pos.store');
    Route::post('customers/quick-store', [PosController::class, 'quickStoreCustomer'])->name('customers.quick-store');
});

