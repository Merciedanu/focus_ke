<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StockController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/stock/updates', [StockController::class, 'getUpdates']);
    Route::get('/stock/product/{product}', [StockController::class, 'getProductStock']);
});
