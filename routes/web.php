<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    // Tampilkan dashboard (butuh autentikasi)
    return redirect('/dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.index');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Inventory (requires auth)
Route::middleware('auth')->group(function () {
    // Products resource (controller enforces admin for mutations)
    Route::get('/products/{product}/qr', [ProductController::class, 'qr'])->name('products.qr');
    Route::resource('products', ProductController::class)->except(['show']);

    Route::get('/stock', [StockMovementController::class, 'index'])->name('stock.index');
    Route::post('/stock', [StockMovementController::class, 'store'])->name('stock.store');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
