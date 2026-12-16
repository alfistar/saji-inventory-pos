<?php

use App\Http\Controllers\AssetInventoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DamageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    $role = Auth::user()?->role;

    return match ($role) {
        'kasir' => redirect()->route('dashboard'),
        'staff_kitchen' => redirect()->route('dashboard'),
        default => redirect()->route('dashboard'),
    };
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard bisa dilihat semua peran yang terautentikasi; menu & aksi non-akses tampil disabled
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Karyawan & Akun: lihat untuk Supervisor & Owner (read-only); kelola penuh khusus Supervisor
    Route::middleware('role:supervisor,owner')->group(function () {
        Route::get('employees', [EmployeeController::class, 'index'])->name('employees.index');
    });

    Route::middleware('role:supervisor')->group(function () {
        Route::get('employees/{employee}/wa-template', [EmployeeController::class, 'waTemplate'])
            ->name('employees.wa-template');
        Route::resource('employees', EmployeeController::class)->except(['index', 'show']);
    });

    // Data Inventori: lihat untuk Owner, Supervisor, Staf Kitchen
    Route::middleware('role:owner,supervisor,staff_kitchen')->group(function () {
        Route::get('materials', [MaterialController::class, 'index'])->name('materials.index');
        Route::get('assets-inventory', [AssetInventoryController::class, 'index'])->name('assets-inventory.index');
        Route::get('/stock-movements', [StockMovementController::class, 'index'])->name('stock-movements.index');
    });

    // Kelola Inventori & Mutasi Stok: Supervisor & Staf Kitchen
    Route::middleware('role:supervisor,staff_kitchen')->group(function () {
        Route::get('materials/create', [MaterialController::class, 'create'])->name('materials.create');
        Route::post('materials', [MaterialController::class, 'store'])->name('materials.store');
        Route::get('materials/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
        Route::put('materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
        Route::delete('materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');

        Route::get('assets-inventory/create', [AssetInventoryController::class, 'create'])->name('assets-inventory.create');
        Route::post('assets-inventory', [AssetInventoryController::class, 'store'])->name('assets-inventory.store');
        Route::get('assets-inventory/{asset}/edit', [AssetInventoryController::class, 'edit'])->name('assets-inventory.edit');
        Route::put('assets-inventory/{asset}', [AssetInventoryController::class, 'update'])->name('assets-inventory.update');
        Route::delete('assets-inventory/{asset}', [AssetInventoryController::class, 'destroy'])->name('assets-inventory.destroy');

        Route::get('/stock-movements/create', [StockMovementController::class, 'create'])->name('stock-movements.create');
        Route::post('/stock-movements', [StockMovementController::class, 'store'])->name('stock-movements.store');
    });

    // Master Produk / Menu: khusus Supervisor
    Route::middleware('role:supervisor')->group(function () {
        Route::resource('products', ProductController::class);
    });

    // Barang Rusak / Kedaluwarsa (Supervisor & Staf Kitchen)
    Route::middleware('role:supervisor,staff_kitchen')->group(function () {
        Route::get('/damages', [DamageController::class, 'index'])->name('damages.index');
        Route::get('/damages/create', [DamageController::class, 'create'])->name('damages.create');
        Route::post('/damages', [DamageController::class, 'store'])->name('damages.store');
    });

    // Daftar pesanan & update status kesiapan (Kasir, Staff Kitchen, Supervisor, Owner)
    Route::middleware('role:kasir,staff_kitchen,supervisor,owner')->group(function () {
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::patch('/sales/{sale}/fulfillment-status', [SaleController::class, 'updateFulfillmentStatus'])
            ->name('sales.fulfillment-status');
    });

    // Transaksi penjualan & Rekap Harian (Kasir & Supervisor)
    Route::middleware('role:kasir,supervisor')->group(function () {
        Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
        Route::get('/sales/daily-report', [SaleController::class, 'dailyReport'])->name('sales.daily-report');
        Route::post('/sales/daily-report/close', [SaleController::class, 'closeDay'])->name('sales.daily-report.close');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
        Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
        Route::patch('/sales/{sale}/payment-status', [SaleController::class, 'updatePaymentStatus'])
            ->name('sales.payment-status');
    });

    // Laporan (Owner & Supervisor)
    Route::middleware('role:owner,supervisor')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
});