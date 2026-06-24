<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MonitoringStockController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserManagementController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::middleware(EnsureUserHasRole::class.':super_admin')->group(function (): void {
        Route::resource('items', ItemController::class);
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('suppliers', SupplierController::class)->except('show');
        Route::resource('users', UserManagementController::class)->except('show');
        Route::get('/audit-log', AuditLogController::class)->name('audit-logs.index');
        Route::get('/settings', SettingController::class)->name('settings.index');
    });

    Route::middleware(EnsureUserHasRole::class.':super_admin,admin_gudang')->group(function (): void {
        Route::resource('stock-ins', StockInController::class)->except('show')->parameters(['stock-ins' => 'stockIn']);
        Route::post('/stock-ins/{stockIn}/submit', [StockInController::class, 'submit'])->name('stock-ins.submit');
        Route::resource('stock-outs', StockOutController::class)->except('show')->parameters(['stock-outs' => 'stockOut']);
        Route::post('/stock-outs/{stockOut}/submit', [StockOutController::class, 'submit'])->name('stock-outs.submit');
    });

    Route::middleware(EnsureUserHasRole::class.':super_admin,admin_gudang,supervisor_gudang')->group(function (): void {
        Route::get('/stock-ins/{stockIn}/attachments/{type}/view', [StockInController::class, 'viewAttachment'])->name('stock-ins.attachments.view');
        Route::get('/stock-ins/{stockIn}/attachments/{type}/download', [StockInController::class, 'downloadAttachment'])->name('stock-ins.attachments.download');
        Route::get('/stock-ins/{stockIn}', [StockInController::class, 'show'])->name('stock-ins.show');
        Route::get('/stock-outs/{stockOut}', [StockOutController::class, 'show'])->name('stock-outs.show');
    });

    Route::middleware(EnsureUserHasRole::class.':super_admin,supervisor_gudang')->group(function (): void {
        Route::get('/approvals/stock-ins', [ApprovalController::class, 'stockIns'])->name('approvals.stock-ins');
        Route::post('/approvals/stock-ins/{stockIn}/approve', [ApprovalController::class, 'approveStockIn'])->name('approvals.stock-ins.approve');
        Route::post('/approvals/stock-ins/{stockIn}/reject', [ApprovalController::class, 'rejectStockIn'])->name('approvals.stock-ins.reject');
        Route::get('/approvals/stock-outs', [ApprovalController::class, 'stockOuts'])->name('approvals.stock-outs');
        Route::post('/approvals/stock-outs/{stockOut}/approve', [ApprovalController::class, 'approveStockOut'])->name('approvals.stock-outs.approve');
        Route::post('/approvals/stock-outs/{stockOut}/reject', [ApprovalController::class, 'rejectStockOut'])->name('approvals.stock-outs.reject');

        Route::get('/reports/stock-ins', [ReportController::class, 'stockIns'])->name('reports.stock-ins');
        Route::get('/reports/stock-ins/export', [ReportController::class, 'exportStockIns'])->name('reports.stock-ins.export');
        Route::get('/reports/stock-outs', [ReportController::class, 'stockOuts'])->name('reports.stock-outs');
        Route::get('/reports/stock-outs/export', [ReportController::class, 'exportStockOuts'])->name('reports.stock-outs.export');
        Route::get('/reports/stocks', [ReportController::class, 'stocks'])->name('reports.stocks');
        Route::get('/reports/stocks/export', [ReportController::class, 'exportStocks'])->name('reports.stocks.export');
    });

    Route::get('/monitoring-stock', MonitoringStockController::class)->name('monitoring.index');
});
