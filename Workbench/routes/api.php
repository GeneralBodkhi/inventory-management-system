<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\KitController;
use App\Http\Controllers\Api\KitItemController;
use App\Http\Controllers\Api\PartTypeController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WarehousePartController;
use App\Http\Controllers\Api\WarehouseKitController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('users', UserController::class);
    Route::apiResource('branches', BranchController::class);
    Route::apiResource('part-types', PartTypeController::class);
    Route::apiResource('kit-item', KitItemController::class);
    Route::apiResource('kits', KitController::class);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('warehouse-parts', WarehousePartController::class);
    Route::apiResource('warehouse-kits', WarehouseKitController::class);
    
});