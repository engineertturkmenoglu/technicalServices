<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\LocationController;
use App\Http\Controllers\Web\MaterialController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\StockMovementController;
use App\Http\Controllers\Web\StockTransferController;
use App\Http\Controllers\Web\SubcontractorController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\WarehouseController;
use App\Http\Controllers\Web\WorkOrderController;
use Illuminate\Support\Facades\Route;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // İş Emirleri
    Route::resource('work-orders', WorkOrderController::class);
    Route::patch('work-orders/{workOrder}/status', [WorkOrderController::class, 'updateStatus'])->name('work-orders.update-status');
    Route::get('work-orders/{workOrder}/close', [WorkOrderController::class, 'showClose'])->name('work-orders.show-close');
    Route::post('work-orders/{workOrder}/close', [WorkOrderController::class, 'close'])->name('work-orders.close');

    // Taşeronlar
    Route::resource('subcontractors', SubcontractorController::class);
    Route::get('subcontractors/{subcontractor}/performance', [SubcontractorController::class, 'performance'])->name('subcontractors.performance');

    // Lokasyonlar (BİM Mağazaları)
    Route::resource('locations', LocationController::class);

    // Depo & Stok
    Route::resource('warehouses', WarehouseController::class);
    Route::resource('materials', MaterialController::class);
    Route::resource('stock-movements', StockMovementController::class)->only(['index', 'create', 'store']);
    Route::resource('stock-transfers', StockTransferController::class);
    Route::patch('stock-transfers/{transfer}/approve', [StockTransferController::class, 'approve'])->name('stock-transfers.approve');
    Route::patch('stock-transfers/{transfer}/complete', [StockTransferController::class, 'complete'])->name('stock-transfers.complete');

    // Raporlar
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('work-orders', [ReportController::class, 'workOrders'])->name('work-orders');
        Route::get('subcontractor-performance', [ReportController::class, 'subcontractorPerformance'])->name('subcontractor-performance');
        Route::get('stock', [ReportController::class, 'stock'])->name('stock');
        Route::get('work-orders/export', [ReportController::class, 'exportWorkOrders'])->name('work-orders.export');
        Route::get('stock/export', [ReportController::class, 'exportStock'])->name('stock.export');
    });

    // Kullanıcı Yönetimi (sadece admin)
    Route::resource('users', UserController::class)->middleware('can:manage-users');
});
