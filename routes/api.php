<?php

use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\Api\ConsumableController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\VendorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::apiResource('assets', AssetController::class);
    Route::apiResource('departments', DepartmentController::class)->only(['index', 'show']);
    Route::apiResource('vendors', VendorController::class)->only(['index', 'show']);
    Route::apiResource('employees', EmployeeController::class)->only(['index', 'show']);
    Route::apiResource('consumables', ConsumableController::class)->only(['index', 'show']);
});
