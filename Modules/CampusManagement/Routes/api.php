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
});
