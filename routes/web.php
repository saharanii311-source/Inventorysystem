<?php

use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'create'])->name('login');
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'destroy'])->name('logout');
    Route::get('/', App\Http\Controllers\DashboardController::class)->name('dashboard');
    Route::get('/transaksi', [App\Http\Controllers\StockMovementController::class, 'index'])->name('movements.index');
    Route::get('/stok/{type}', [App\Http\Controllers\StockMovementController::class, 'create'])
        ->whereIn('type', ['masuk', 'keluar'])->name('movements.create');
    Route::post('/stok/{type}', [App\Http\Controllers\StockMovementController::class, 'store'])
        ->whereIn('type', ['masuk', 'keluar'])->name('movements.store');
    Route::get('/laporan', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [App\Http\Controllers\ReportController::class, 'export'])->name('reports.export');

    Route::get('/supplier', [App\Http\Controllers\SupplierController::class, 'index'])->name('suppliers.index');
    Route::middleware('role:admin')->group(function () {
        Route::resource('supplier', App\Http\Controllers\SupplierController::class)
            ->except(['index', 'show'])
            ->names('suppliers');
    });

    Route::resource('produk', App\Http\Controllers\ProductController::class)
        ->parameters(['produk' => 'product'])
        ->names('products')
        ->except(['show']);
});
