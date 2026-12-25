<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetMovementController;
use App\Http\Controllers\BulkAssetController;
use App\Http\Controllers\ConsumableController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MaintenanceRecordController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RepairTicketController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('assets/import', [AssetController::class, 'importForm'])->name('assets.import-form');
    Route::post('assets/import', [AssetController::class, 'import'])->name('assets.import');
    Route::get('assets/import/template', [AssetController::class, 'template'])->name('assets.import-template');
    Route::get('assets/export', [AssetController::class, 'export'])->name('assets.export');
    Route::post('assets/bulk', [BulkAssetController::class, 'store'])->name('assets.bulk');
    Route::get('assets/{asset}/qr-code', [AssetController::class, 'qrCode'])->name('assets.qr-code');
    Route::resource('assets', AssetController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('vendors', VendorController::class);
    Route::resource('consumables', ConsumableController::class);

    Route::resource('assets.maintenance-records', MaintenanceRecordController::class)->except('show');
    Route::resource('assets.repair-tickets', RepairTicketController::class)->except('show');
    Route::resource('assets.movements', AssetMovementController::class)->only(['index', 'create', 'store']);

    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{key}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{key}/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('/reports/{key}/excel', [ReportController::class, 'excel'])->name('reports.excel');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/api-tokens', [ApiTokenController::class, 'store'])->name('api-tokens.store');
    Route::delete('/api-tokens/{tokenId}', [ApiTokenController::class, 'destroy'])->name('api-tokens.destroy');
});

require __DIR__.'/auth.php';
