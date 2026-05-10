<?php

use App\Http\Controllers\Web\Brand\BrandController;
use App\Http\Controllers\Web\Category\CategoryController;
use App\Http\Controllers\Web\Customer\CustomerController;
use App\Http\Controllers\Web\Deshboard\DashboardController;
use App\Http\Controllers\Web\Product\ProductController;
use App\Http\Controllers\Web\Purchase\PurchaseController;
use App\Http\Controllers\Web\Sale\SaleController;
use App\Http\Controllers\Web\Supplier\SupplierController;
use App\Http\Controllers\Web\Unit\UnitController;
use App\Http\Controllers\Web\Report\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\ExpenseCategory\ExpenseCategoryController;
use App\Http\Controllers\Web\Expense\ExpenseController;
use App\Http\Controllers\Web\POS\POSController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

    // categories
    Route::resource('categories', CategoryController::class);

    // brands
    Route::resource('brands', BrandController::class);

    // units
    Route::resource('units', UnitController::class);

    // products
    Route::resource('products', ProductController::class);

    // customers
    Route::resource('customers', CustomerController::class);

    // suppliers
    Route::resource('suppliers', SupplierController::class);

    // purchases
    Route::resource('purchases', PurchaseController::class);

    // sales
    Route::resource('sales', SaleController::class);

    Route::prefix('reports')->group(function () {
        Route::get('/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
        Route::get('/purchases', [ReportController::class, 'purchaseReport'])->name('reports.purchases');
        Route::get('/stock', [ReportController::class, 'stockReport'])->name('reports.stock');
        Route::get('/profit', [ReportController::class, 'profitReport'])->name('reports.profit');
    });

    // expense categories
    Route::resource('expense-categories', ExpenseCategoryController::class);

    // expenses
    Route::resource('expenses',ExpenseController::class);

    // pos
    Route::get('/pos', [POSController::class,'index'])->name('pos.index');
});

require __DIR__ . '/auth.php';
