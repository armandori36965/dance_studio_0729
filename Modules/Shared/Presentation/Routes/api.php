<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Shared Module API Routes
|--------------------------------------------------------------------------
|
| 這裡定義 Shared 模組的 API 路由
|
*/

// API 版本前綴
Route::prefix('v1')->group(function () {

    // 認證相關 API
    Route::post('/auth/login', function () {
        // JWT 登入邏輯
        return response()->json(['message' => 'Login endpoint']);
    })->name('api.auth.login');

    Route::post('/auth/logout', function () {
        // JWT 登出邏輯
        return response()->json(['message' => 'Logout endpoint']);
    })->name('api.auth.logout')->middleware('auth:api');

    Route::post('/auth/refresh', function () {
        // JWT token 刷新邏輯
        return response()->json(['message' => 'Refresh endpoint']);
    })->name('api.auth.refresh')->middleware('auth:api');

    // 通知相關 API
    Route::post('/notifications/send', function () {
        // 發送通知邏輯
        return response()->json(['message' => 'Send notification endpoint']);
    })->name('api.notifications.send')->middleware('auth:api');

    // 系統狀態 API
    Route::get('/health', function () {
        return response()->json([
            'status' => 'healthy',
            'timestamp' => now()->toISOString(),
            'version' => config('app.version', '1.0.0')
        ]);
    })->name('api.health.check');

    // 系統資訊 API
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
    })->name('api.system.info')->middleware('auth:api');

    // 權限檢查 API
    Route::get('/permissions/check/{permission}', function ($permission) {
        // 權限檢查邏輯
        return response()->json([
            'permission' => $permission,
            'has_permission' => true // 這裡應該實作實際的權限檢查
        ]);
    })->name('api.permissions.check')->middleware('auth:api');

    // 角色檢查 API
    Route::get('/roles/check/{role}', function ($role) {
        // 角色檢查邏輯
        return response()->json([
            'role' => $role,
            'has_role' => true // 這裡應該實作實際的角色檢查
        ]);
    })->name('api.roles.check')->middleware('auth:api');
});
