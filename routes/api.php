<?php

use App\Http\Controllers\Api\V1\AttendantController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\VehicleController;
use App\Http\Controllers\Api\V1\WalletController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// V1 API
Route::prefix('v1')->group(function () {
    Route::get('health', function () {
        return response()->json([
            'status' => 'ok',
            'message' => 'API is running',
            'timestamp' => now()->toIso8601String(),
        ]);
    });

    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);

        // Attendant (station) – rate limit sensitive endpoints
        Route::prefix('attendant')->middleware('throttle:60,1')->group(function () {
            Route::post('shift/start', [AttendantController::class, 'startShift']);
            Route::post('shift/end', [AttendantController::class, 'endShift']);
            Route::get('shift/transactions', [AttendantController::class, 'shiftTransactions']);
            Route::post('scan', [AttendantController::class, 'scanPreview'])->middleware('throttle:30,1');
            Route::post('confirm', [AttendantController::class, 'confirmFueling'])->middleware('throttle:20,1');
        });

        // Customer
        Route::get('wallets', [WalletController::class, 'index']);
        Route::post('wallets/transfer', [WalletController::class, 'transferToVehicle']);
        Route::apiResource('vehicles', VehicleController::class)->only(['index', 'store', 'show', 'update']);
        Route::post('vehicles/{id}/rotate-qr', [VehicleController::class, 'rotateQrToken']);
    });
});
