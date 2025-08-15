<?php

use Illuminate\Support\Facades\Route;
use Modules\CampusManagement\Http\Controllers\CampusController;

/*
|--------------------------------------------------------------------------
| CampusManagement API Routes
|--------------------------------------------------------------------------
|
| 校區管理模組的API路由
|
*/

Route::prefix('campusmanagement')->name('campusmanagement.')->group(function () {
    Route::apiResource('campuses', CampusController::class);
    
    // 額外的校區操作API路由
    Route::post('campuses/{id}/activate', [CampusController::class, 'activate'])->name('campuses.activate');
    Route::post('campuses/{id}/deactivate', [CampusController::class, 'deactivate'])->name('campuses.deactivate');
});
