<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\OwnerFundTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

// Rute Autentikasi Tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Logout (Wajib Login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute Aplikasi Terproteksi (Wajib Login & Akun Aktif)
Route::middleware(['auth', 'role:admin,cashier'])->group(function () {
    // Dashboard Sentral
    Route::get('/', function () {
        return view('welcome');
    })->name('dashboard');

    // Penjualan & Kasir (Bisa diakses Admin & Kasir)
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::post('/sales/{sale}/items', [SaleController::class, 'storeItem'])->name('sales.items.store');
    Route::post('/sales/{sale}/complete', [SaleController::class, 'complete'])->name('sales.complete');
    Route::post('/sales/{sale}/payments', [SaleController::class, 'recordPayment'])->name('sales.payments.store');

    // Katalog Produk & Stok (Bisa dilihat Admin & Kasir)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    // Khusus Pemilik Warung (Admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::get('/owner-fund-transactions', [OwnerFundTransactionController::class, 'index'])->name('owner_fund_transactions.index');
        Route::get('/owner-fund-transactions/create', [OwnerFundTransactionController::class, 'create'])->name('owner_fund_transactions.create');
        Route::post('/owner-fund-transactions', [OwnerFundTransactionController::class, 'store'])->name('owner_fund_transactions.store');

        // Form Tambah Produk (Didaftarkan sebelum {product} agar tidak tertimpa)
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle_status');
        Route::post('/products/{product}/units', [ProductController::class, 'storeUnit'])->name('products.units.store');
        Route::put('/products/{product}/units/{productUnit}', [ProductController::class, 'updateUnit'])->name('products.units.update');
        Route::delete('/products/{product}/units/{productUnit}', [ProductController::class, 'destroyUnit'])->name('products.units.destroy');

        // Pembelian & Kulakan Stok
        Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');
        Route::get('/purchases/{purchase}/items/create', [PurchaseController::class, 'createItem'])->name('purchases.items.create');
        Route::post('/purchases/{purchase}/items', [PurchaseController::class, 'storeItem'])->name('purchases.items.store');
        Route::post('/purchases/{purchase}/receive', [PurchaseController::class, 'receive'])->name('purchases.receive');

        // Audit Riwayat Mutasi Stok
        Route::get('/stock-movements', [StockMovementController::class, 'index'])->name('stock_movements.index');
    });

    // Detail Produk (Didaftarkan setelah /create)
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
});
