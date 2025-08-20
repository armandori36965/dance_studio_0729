<?php

use Illuminate\Support\Facades\Route;
use Modules\FinancialManagement\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| FinancialManagement Web Routes
|--------------------------------------------------------------------------
|
| 這裡定義財務管理模組的 Web 路由
|
*/

Route::prefix('financial')->name('financial.')->group(function () {
    // 付款管理頁面路由
    Route::resource('payments', PaymentController::class);

    // 財務儀表板
    Route::get('dashboard', function () {
        return view('financialmanagement::dashboard');
    })->name('dashboard');

    // 財務報表
    Route::get('reports', function () {
        return view('financialmanagement::reports');
    })->name('reports');

    // 發票管理
    Route::get('invoices', function () {
        return view('financialmanagement::invoices');
    })->name('invoices');
});
