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

Route::middleware(['auth:sanctum'])->prefix('v1/campusmanagement')->name('api.campusmanagement.')->group(function () {
    Route::apiResource('campuses', CampusController::class);
});
