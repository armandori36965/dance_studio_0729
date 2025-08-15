<?php

use Illuminate\Support\Facades\Route;
use Modules\CampusManagement\Http\Controllers\CampusController;

/*
|--------------------------------------------------------------------------
| CampusManagement Web Routes
|--------------------------------------------------------------------------
|
| 校區管理模組的Web路由
|
*/

Route::prefix('campusmanagement')->name('campusmanagement.')->group(function () {
    Route::resource('campuses', CampusController::class);
    
    // 額外的校區操作路由
    Route::post('campuses/{id}/activate', [CampusController::class, 'activate'])->name('campuses.activate');
    Route::post('campuses/{id}/deactivate', [CampusController::class, 'deactivate'])->name('campuses.deactivate');
});
