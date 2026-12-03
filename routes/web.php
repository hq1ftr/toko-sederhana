
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SaleController;

// Halaman utama
Route::get('/', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');
// Authentication untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

});

// Logout hanya untuk pengguna yang sudah login
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Seluruh halaman inventaris hanya dapat diakses setelah login
Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('suppliers', SupplierController::class);

    // Stock In dan Stock Out
    Route::get('/stock-movements', [StockMovementController::class, 'index'])
        ->name('stock-movements.index');

    Route::get('/stock-movements/in', [StockMovementController::class, 'createIn'])
        ->name('stock-movements.create-in');

    Route::get('/stock-movements/out', [StockMovementController::class, 'createOut'])
        ->name('stock-movements.create-out');

    Route::post('/stock-movements', [StockMovementController::class, 'store'])
        ->name('stock-movements.store');

    // Point of Sale (POS)
    Route::get('/pos', [SaleController::class, 'index'])
        ->name('pos.index');

    Route::post('/pos/checkout', [SaleController::class, 'checkout'])
        ->name('pos.checkout');

    // Riwayat dan detail penjualan
    Route::get('/sales', [SaleController::class, 'history'])
        ->name('sales.index');

    Route::get('/sales/{sale}', [SaleController::class, 'show'])
        ->name('sales.show');
});
