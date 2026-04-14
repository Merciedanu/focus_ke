<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\PaymentController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API routes (no authentication required for stock checks)
Route::post('/stock/batch', [StockController::class, 'getMultipleStocks'])->name('api.stock.batch');
Route::get('/stock/{id}', [StockController::class, 'getStock'])->name('api.stock.single');

// Protected API routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/low-stock-alerts', [StockController::class, 'getLowStockAlerts']);
    Route::post('/mpesa/callback', [PaymentController::class, 'mpesaCallback'])->name('api.mpesa.callback');
    Route::post('/mpesa/timeout', [PaymentController::class, 'mpesaTimeout'])->name('api.mpesa.timeout');
});
