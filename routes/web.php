<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;

Route::get('/', function () {
    return view('welcome');
});

// Produk dan Satuan
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle_status');
Route::post('/products/{product}/units', [ProductController::class, 'storeUnit'])->name('products.units.store');
Route::put('/products/{product}/units/{productUnit}', [ProductController::class, 'updateUnit'])->name('products.units.update');
Route::delete('/products/{product}/units/{productUnit}', [ProductController::class, 'destroyUnit'])->name('products.units.destroy');

Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');
Route::get('/purchases/{purchase}/items/create', [PurchaseController::class, 'createItem'])->name('purchases.items.create');
Route::post('/purchases/{purchase}/items', [PurchaseController::class, 'storeItem'])->name('purchases.items.store');
Route::post('/purchases/{purchase}/receive', [PurchaseController::class, 'receive'])->name('purchases.receive');
Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
Route::post('/sales/{sale}/items', [SaleController::class, 'storeItem'])->name('sales.items.store');
Route::post('/sales/{sale}/complete', [SaleController::class, 'complete'])->name('sales.complete');
Route::post('/sales/{sale}/payments', [SaleController::class, 'recordPayment'])->name('sales.payments.store');
Route::get('/stock-movements', [StockMovementController::class, 'index'])->name('stock_movements.index');
