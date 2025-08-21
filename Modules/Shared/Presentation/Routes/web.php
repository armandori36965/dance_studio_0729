<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Shared Module Web Routes
|--------------------------------------------------------------------------
|
| 這裡定義 Shared 模組的網頁路由
|
*/

// 錯誤頁面路由
Route::get('/error/unauthorized', function () {
    return view('shared::errors.unauthorized');
})->name('error.unauthorized');

Route::get('/error/not-found', function () {
    return view('shared::errors.not-found');
})->name('error.not-found');

Route::get('/error/server-error', function () {
    return view('shared::errors.server-error');
})->name('error.server-error');

// 系統狀態檢查路由
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toISOString(),
        'version' => config('app.version', '1.0.0')
    ]);
})->name('health.check');

// 系統資訊路由
Route::get('/system/info', function () {
    return response()->json([
        'app_name' => config('app.name'),
        'app_version' => config('app.version', '1.0.0'),
        'php_version' => PHP_VERSION,
        'laravel_version' => app()->version(),
        'environment' => config('app.env'),
        'debug_mode' => config('app.debug'),
        'timezone' => config('app.timezone'),
        'locale' => config('app.locale'),
    ]);
})->name('system.info')->middleware('auth');

// Admin 管理後台路由
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/overview', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'overview'])->name('admin.overview');
    Route::get('/settings', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'settings'])->name('admin.settings');
    // 測試頁面路由（可選）
    Route::get('/test', function () {
        return view('shared::admin.test');
    })->name('admin.test');
});
