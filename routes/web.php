<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceCategoryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BranchPriceController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Route Pengguna yang Sudah Login
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'branch.active'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])->name('dashboard');

    // Pergantian cabang aktif
    Route::post('/branch/switch', [
        BranchController::class,
        'switch'
    ])->name('branch.switch');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::get('/orders/{order}/print', [OrderController::class, 'print'])
        ->name('orders.print');

    /*
    |--------------------------------------------------------------------------
    | Master Data - Semua Role yang Sudah Login
    |--------------------------------------------------------------------------
    */

    // Pelanggan: Owner, Admin Cabang, dan Kasir
    Route::resource('customers', CustomerController::class)
        ->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | Master Data - Khusus Owner dan Admin Cabang
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:owner,admin_cabang'])->group(function () {

        // Kategori Layanan
        Route::resource(
            'service-categories',
            ServiceCategoryController::class
        )->except(['show']);

        // Layanan
        Route::resource(
            'services',
            ServiceController::class
        )->except(['show']);

        // Harga Cabang
        Route::resource(
            'branch-prices',
            BranchPriceController::class
        )->except(['show']);

        // Metode Pembayaran
        Route::resource(
            'payment-methods',
            PaymentMethodController::class
        )->except(['show']);

    });

});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';