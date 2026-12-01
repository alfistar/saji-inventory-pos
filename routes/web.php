<?php

use App\Http\Controllers\AssetInventoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MaterialController;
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

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/app', function () {
        return view('layout.app');
    })->name('app');

    Route::resource('materials', MaterialController::class);
    Route::resource('assets-inventory', AssetInventoryController::class)
        ->parameters(['assets-inventory' => 'asset']);
    Route::get('/stock-movements', [StockMovementController::class, 'index'])
        ->name('stock-movements.index');
    Route::get('/stock-movements/create', [StockMovementController::class, 'create'])
        ->name('stock-movements.create');
    Route::post('/stock-movements', [StockMovementController::class, 'store'])
        ->name('stock-movements.store');
});