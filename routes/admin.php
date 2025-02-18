<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MainCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::prefix('main-category')->group(function () {
            Route::get('/', [MainCategoryController::class, 'index'])->name('main-category');
        });

        Route::prefix('sub-category')->group(function () {
            Route::get('/', [SubCategoryController::class, 'index'])->name('sub-category');
        });

        Route::prefix('product')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('product');
            Route::get('/product-list', [ProductController::class, 'productList'])->name('product.list');
            Route::get('/view/{product_id}', [ProductController::class, 'view'])->name('product.view');
            Route::get('/add', [ProductController::class, 'add'])->name('product.add');
            Route::get('/edit/{product_id}', [ProductController::class, 'edit'])->name('product.edit');
            Route::patch('/create', [ProductController::class, 'create'])->name('product.create');
            Route::patch('/update/{product_id}', [ProductController::class, 'update'])->name('product.update');
            Route::delete('/delete/{product_id}', [ProductController::class, 'destroy'])->name('product.destroy');
        });

        Route::prefix('report')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('report');
        });

        Route::prefix('system')->group(function () {
            Route::get('/', [SystemController::class, 'index'])->name('system');
        });
    });
});
