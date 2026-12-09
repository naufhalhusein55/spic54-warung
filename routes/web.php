<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RawMaterialController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\StockLogController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\Api\InventoryApiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockOpnameController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('materials', RawMaterialController::class);
    Route::resource('products', ProductController::class);
    Route::resource('procurements', ProcurementController::class);
    Route::resource('stock-logs', StockLogController::class);
    Route::resource('sales', SaleController::class);
    Route::resource('stock-opnames', StockOpnameController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

Route::prefix('api/v1')->name('api.v1.')->group(function () {
    Route::get('/summary', [InventoryApiController::class, 'summary'])->name('summary');
    Route::get('/materials', [InventoryApiController::class, 'materials'])->name('materials');
    Route::get('/products', [InventoryApiController::class, 'products'])->name('products');
    Route::get('/stock-logs', [InventoryApiController::class, 'stockLogs'])->name('stock-logs');
    Route::get('/sales', [InventoryApiController::class, 'sales'])->name('sales');
});