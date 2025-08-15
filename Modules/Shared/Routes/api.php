<?php

use Illuminate\Support\Facades\Route;
use Modules\Shared\Http\Controllers\SharedController;
use Modules\Shared\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Shared Module API Routes
|--------------------------------------------------------------------------
|
| 這裡是 Shared 模組的 API 路由
|
*/

Route::prefix('v1')->middleware(['api'])->group(function () {
    // 認證 API 路由（公開）
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])
            ->name('api.auth.login');
        Route::post('/register', [AuthController::class, 'register'])
            ->name('api.auth.register');
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('api.auth.logout')
            ->middleware(['auth:api']);
        Route::post('/refresh', [AuthController::class, 'refresh'])
            ->name('api.auth.refresh')
            ->middleware(['auth:api']);
        Route::get('/me', [AuthController::class, 'me'])
            ->name('api.auth.me')
            ->middleware(['auth:api']);
    });

    // 公開 API 路由
    Route::get('/health', [SharedController::class, 'healthCheck'])
        ->name('api.health.check');

    // 需要認證的 API 路由
    Route::middleware(['auth:api'])->group(function () {
        // 儀表板 API
        Route::get('/dashboard/stats', [SharedController::class, 'dashboardStats'])
            ->name('api.dashboard.stats');

        // 系統狀態 API
        Route::get('/system/status', [SharedController::class, 'systemStatusApi'])
            ->name('api.system.status')
            ->middleware(['permission:system.view']);

        // 系統設定 API
        Route::prefix('/system/settings')->middleware(['permission:system.settings'])->group(function () {
            Route::get('/', [SharedController::class, 'getSystemSettings'])
                ->name('api.system.settings.get');
            Route::post('/', [SharedController::class, 'updateSystemSettings'])
                ->name('api.system.settings.update');
            Route::get('/{key}', [SharedController::class, 'getSystemSetting'])
                ->name('api.system.settings.get.key');
        });

        // 審計日誌 API
        Route::prefix('/audit-logs')->middleware(['permission:audit.view'])->group(function () {
            Route::get('/', [SharedController::class, 'getAuditLogs'])
                ->name('api.audit.logs');
            Route::get('/{id}', [SharedController::class, 'getAuditLog'])
                ->name('api.audit.logs.show');
            Route::post('/export', [SharedController::class, 'exportAuditLogs'])
                ->name('api.audit.logs.export');
        });

        // 錯誤追蹤 API
        Route::prefix('/error-tracking')->middleware(['permission:system.monitor'])->group(function () {
            Route::get('/', [SharedController::class, 'getErrorStats'])
                ->name('api.error.stats');
            Route::get('/trends', [SharedController::class, 'getErrorTrends'])
                ->name('api.error.trends');
            Route::post('/clear', [SharedController::class, 'clearErrorLogs'])
                ->name('api.error.clear');
        });

        // 通知 API
        Route::prefix('/notifications')->group(function () {
            Route::post('/send', [SharedController::class, 'sendNotification'])
                ->name('api.notifications.send')
                ->middleware(['permission:notifications.send']);
            Route::get('/test', [SharedController::class, 'testNotification'])
                ->name('api.notifications.test')
                ->middleware(['permission:system.test']);
        });

        // 快取管理 API
        Route::prefix('/cache')->middleware(['permission:system.cache'])->group(function () {
            Route::get('/stats', [SharedController::class, 'getCacheStats'])
                ->name('api.cache.stats');
            Route::post('/clear', [SharedController::class, 'clearCacheApi'])
                ->name('api.cache.clear');
            Route::post('/clear/{tag}', [SharedController::class, 'clearCacheByTagApi'])
                ->name('api.cache.clear.tag');
            Route::get('/keys', [SharedController::class, 'getCacheKeys'])
                ->name('api.cache.keys');
        });

        // 佇列管理 API
        Route::prefix('/queue')->middleware(['permission:system.queue'])->group(function () {
            Route::get('/stats', [SharedController::class, 'getQueueStats'])
                ->name('api.queue.stats');
            Route::get('/jobs', [SharedController::class, 'getQueueJobs'])
                ->name('api.queue.jobs');
            Route::post('/retry/{id}', [SharedController::class, 'retryJobApi'])
                ->name('api.queue.retry');
            Route::delete('/delete/{id}', [SharedController::class, 'deleteJobApi'])
                ->name('api.queue.delete');
            Route::post('/clear', [SharedController::class, 'clearQueue'])
                ->name('api.queue.clear');
        });

        // 系統資訊 API
        Route::get('/system/info', [SharedController::class, 'systemInfoApi'])
            ->name('api.system.info')
            ->middleware(['permission:system.info']);

        // 驗證 API
        Route::prefix('/validation')->group(function () {
            Route::post('/email', [SharedController::class, 'validateEmail'])
                ->name('api.validation.email');
            Route::post('/phone', [SharedController::class, 'validatePhone'])
                ->name('api.validation.phone');
            Route::post('/id-number', [SharedController::class, 'validateIdNumber'])
                ->name('api.validation.id_number');
            Route::post('/password', [SharedController::class, 'validatePassword'])
                ->name('api.validation.password');
        });

        // 加密/解密 API
        Route::prefix('/encryption')->middleware(['permission:system.encryption'])->group(function () {
            Route::post('/encrypt', [SharedController::class, 'encryptData'])
                ->name('api.encryption.encrypt');
            Route::post('/decrypt', [SharedController::class, 'decryptData'])
                ->name('api.encryption.decrypt');
        });

        // 測試路由（僅用於測試）
        Route::prefix('/test')->group(function () {
            Route::get('/permission/{permission}', [SharedController::class, 'testPermission'])
                ->name('api.test.permission');
            Route::get('/role/{role}', [SharedController::class, 'testRole'])
                ->name('api.test.role');
        });
    });
});
