<?php

use App\Http\Controllers\BackupController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CurrencyRateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MainCategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SubCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/switch-locale/{locale}', [LanguageController::class, 'switchLocale'])->name('switch-language');
Route::middleware('auth')->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::prefix('main-category')->middleware('authority:9,1')->group(function () {
            Route::get('/', [MainCategoryController::class, 'index'])->name('main_category');
            Route::get('/view/{main_category_id}', [MainCategoryController::class, 'view'])->name('main_category.view');
            Route::get('/add', [MainCategoryController::class, 'add'])->name('main_category.add');
            Route::get('/edit/{main_category_id}', [MainCategoryController::class, 'edit'])->name('main_category.edit');
            Route::patch('/create', [MainCategoryController::class, 'create'])->name('main_category.create');
            Route::patch('/update/{main_category_id}', [MainCategoryController::class, 'update'])->name('main_category.update');
            Route::delete('/delete/{main_category_id}', [MainCategoryController::class, 'destroy'])->name('main_category.destroy');
        });

        Route::prefix('sub-category')->middleware('authority:9,1')->group(function () {
            Route::get('/', [SubCategoryController::class, 'index'])->name('sub_category');
            Route::get('/view/{sub_category_id}', [SubCategoryController::class, 'view'])->name('sub_category.view');
            Route::get('/add', [SubCategoryController::class, 'add'])->name('sub_category.add');
            Route::get('/edit/{sub_category_id}', [SubCategoryController::class, 'edit'])->name('sub_category.edit');
            Route::patch('/create', [SubCategoryController::class, 'create'])->name('sub_category.create');
            Route::patch('/update/{sub_category_id}', [SubCategoryController::class, 'update'])->name('sub_category.update');
            Route::delete('/delete/{sub_category_id}', [SubCategoryController::class, 'destroy'])->name('sub_category.destroy');
        });

        Route::prefix('product')->middleware('authority:9,1')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('product');
            Route::get('/view/{product_id}', [ProductController::class, 'view'])->name('product.view');
            Route::get('/add', [ProductController::class, 'add'])->name('product.add');
            Route::get('/edit/{product_id}', [ProductController::class, 'edit'])->name('product.edit');
            Route::patch('/create', [ProductController::class, 'create'])->name('product.create');
            Route::patch('/update/{product_id}', [ProductController::class, 'update'])->name('product.update');
            Route::delete('/delete/{product_id}', [ProductController::class, 'destroy'])->name('product.destroy');
            Route::post('/scan-product-code', [ProductController::class, 'scanProductCode'])->name('product.scan');
            Route::get('/get-subcategories/{main_category_id}', [ProductController::class, 'getSubcategories'])->name('product.get-subcategories');
            Route::get('/import', [ProductController::class, 'showImportForm'])->name('product.import');
            Route::post('/import', [ProductController::class, 'processImport'])->name('product.import.process');
            Route::get('/import/template0', [ProductController::class, 'downloadTemplateForType0'])->name('product.import.template0');
            Route::get('/import/template1', [ProductController::class, 'downloadTemplateForType1And2'])->name('product.import.template1');
        });

        Route::prefix('report')->middleware('authority:9,1')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('report');
            Route::get('/daily', [ReportController::class, 'dailyReport'])->name('report.daily');
            Route::get('/monthly', [ReportController::class, 'monthlyReport'])->name('report.monthly');
            Route::get('/yearly', [ReportController::class, 'yearlyReport'])->name('report.yearly');
            Route::get('/profit', [ReportController::class, 'profitReport'])->name('report.profit')->middleware('authority:9');
            Route::get('/inventory', [ReportController::class, 'inventoryReport'])->name('report.inventory');
            Route::get('/top-selling', [ReportController::class, 'topSellingReport'])->name('report.top_selling');
        });

        Route::prefix('setting')->middleware('authority:9,1')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('setting');
            Route::patch('/update', [SettingController::class, 'update'])->name('setting.update');
        });

        Route::prefix('order')->middleware('authority:9,1')->group(function () {
            Route::get('/view/{order_id}', [OrderController::class, 'view'])->name('order.view');
            Route::post('/create', [OrderController::class, 'create'])->name('order.create');
        });

        Route::prefix('currency-rate')->middleware('authority:9,1')->group(function () {
            Route::get('/', [CurrencyRateController::class, 'index'])->name('currency_rate');
            Route::patch('/update', [CurrencyRateController::class, 'update'])->name('currency_rate.update');
        });

        Route::prefix('cart')->middleware('authority:9,1')->group(function () {
            Route::post('/add', [CartController::class, 'addToCart'])->name('cart.add');
            Route::post('/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
            Route::get('/get', [CartController::class, 'getCart'])->name('cart.get');
        });

        Route::prefix('export')->middleware('authority:9,1')->group(function () {
            Route::get('/daily-report-csv', [ExportController::class, 'exportDailyReportCSV'])->name('daily_report_csv');
        });

        Route::get('/backup', [BackupController::class, 'createBackup'])->name('backup.create');
    });
});
