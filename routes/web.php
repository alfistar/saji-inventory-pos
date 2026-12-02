<?php

use App\Http\Controllers\AssetInventoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DamageController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard dihubungkan ke data aktual
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/app', function () {
        return view('layout.app');
    })->name('app');

    Route::resource('materials', MaterialController::class);
    Route::resource('assets-inventory', AssetInventoryController::class)
        ->parameters(['assets-inventory' => 'asset']);
    Route::resource('products', ProductController::class);

    Route::get('/stock-movements', [StockMovementController::class, 'index'])
        ->name('stock-movements.index');
    Route::get('/stock-movements/create', [StockMovementController::class, 'create'])
        ->name('stock-movements.create');
    Route::post('/stock-movements', [StockMovementController::class, 'store'])
        ->name('stock-movements.store');

    Route::get('/damages', [DamageController::class, 'index'])->name('damages.index');
    Route::get('/damages/create', [DamageController::class, 'create'])->name('damages.create');
    Route::post('/damages', [DamageController::class, 'store'])->name('damages.store');

    // Kasir penjualan, riwayat & detail nota
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::patch('/sales/{sale}/payment-status', [SaleController::class, 'updatePaymentStatus'])
        ->name('sales.payment-status');

    // Laporan stok & penjualan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});