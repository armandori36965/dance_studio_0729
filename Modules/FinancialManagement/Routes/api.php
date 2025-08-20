<?php

use Illuminate\Support\Facades\Route;
use Modules\FinancialManagement\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| FinancialManagement API Routes
|--------------------------------------------------------------------------
|
| 這裡定義財務管理模組的 API 路由
|
*/

Route::prefix('financial')->group(function () {
    // 付款管理路由
    Route::apiResource('payments', PaymentController::class);

    // 額外的付款相關路由
    Route::prefix('payments')->group(function () {
        Route::get('user/{userId}', [PaymentController::class, 'getUserPayments']);
        Route::post('{id}/process', [PaymentController::class, 'processPayment']);
        Route::post('{id}/cancel', [PaymentController::class, 'cancelPayment']);
    });
});
