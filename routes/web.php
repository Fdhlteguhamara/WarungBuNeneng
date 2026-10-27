<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;

Route::get('/', function () {
    return view('welcome');
});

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
