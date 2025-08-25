<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');

    Route::middleware(['vendor'])->prefix('vendor')->as('vendor.')->group(function () {
        Route::resource('products', \App\Http\Controllers\Vendor\ProductController::class);
    });

    Route::middleware(['admin'])->prefix('admin')->as('admin.')->group(function () {
        Route::get('products', [\App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
        Route::post('/products/{product}/approve',
            [\App\Http\Controllers\Admin\ProductController::class, 'approve'])->name('products.approve');
        Route::post('/products/{product}/reject',
            [\App\Http\Controllers\Admin\ProductController::class, 'reject'])->name('products.reject');
    });
});



