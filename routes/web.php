<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfitReportController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CashierDashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ExpenseCategoryController;

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->role === 'kasir') {
        return redirect()->route('kasir.dashboard');
    }

    abort(403, 'Dashboard untuk akun ini belum tersedia.');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware('role:admin')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('categories', CategoryController::class)
            ->except(['show']);

            Route::get('products/{product}/barcode', [ProductController::class, 'barcode'])
    ->name('products.barcode');

            Route::resource('products', ProductController::class)
    ->except(['show']);
    
        Route::resource('suppliers', SupplierController::class)
            ->except(['show']);
    Route::get('purchases', [PurchaseController::class, 'index'])
    ->name('purchases.index');

Route::get('purchases/create', [PurchaseController::class, 'create'])
    ->name('purchases.create');

Route::post('purchases', [PurchaseController::class, 'store'])
    ->name('purchases.store');

Route::get('purchases/{purchase}', [PurchaseController::class, 'show'])
    ->name('purchases.show');

Route::post('purchases/{purchase}/receive', [PurchaseController::class, 'receive'])
    ->name('purchases.receive');
    
Route::get('sales', [SaleController::class, 'index'])
    ->name('sales.index');

Route::get('sales/create', [SaleController::class, 'create'])
    ->name('sales.create');

Route::post('sales', [SaleController::class, 'store'])
    ->name('sales.store');

Route::get('sales/{sale}', [SaleController::class, 'show'])
    ->name('sales.show');  

Route::get('reports', [ReportController::class, 'index'])
    ->name('reports.index'); 

Route::resource('expenses', ExpenseController::class)
    ->except(['show'])
    ->names('expenses');    

Route::resource('services', ServiceController::class)
    ->except(['show']);

Route::resource('expense-categories', ExpenseCategoryController::class)
    ->only(['index', 'store', 'update', 'destroy']);

Route::get('profit-reports', [ProfitReportController::class, 'index'])
    ->name('profit-reports.index');
    
Route::get('stocks', [StockController::class, 'index'])
    ->name('stocks.index');

    Route::get('stocks/create', [StockController::class, 'create'])
    ->name('stocks.create');

Route::post('stocks', [StockController::class, 'store'])
    ->name('stocks.store');

Route::resource('users', UserController::class)->except(['show', 'destroy']);

Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
    ->name('users.toggle-status');
    
});

Route::prefix('kasir')
    ->name('kasir.')
    ->middleware('role:kasir')
    ->group(function () {
        // Dashboard Kasir
        Route::get('/dashboard', [CashierDashboardController::class, 'index'])
            ->name('dashboard');

        // Transaksi Penjualan Kasir
        Route::get('/sales', [SaleController::class, 'index'])
            ->name('sales.index');

        Route::get('/sales/create', [SaleController::class, 'create'])
            ->name('sales.create');

        Route::post('/sales', [SaleController::class, 'store'])
            ->name('sales.store');

        Route::get('/sales/{sale}', [SaleController::class, 'show'])
            ->name('sales.show');
    });

require __DIR__.'/auth.php';
