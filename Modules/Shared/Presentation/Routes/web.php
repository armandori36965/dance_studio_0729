<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Shared Module Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for the Shared module.
| These routes are loaded by the RouteServiceProvider.
|
*/

// 權限測試路由
Route::prefix('admin/test')->name('admin.test.')->group(function () {
    Route::get('/permissions', function () {
        return view('shared::admin.test-permissions');
    })->name('permissions');

    Route::get('/components', function () {
        return view('shared::admin.test-components');
    })->name('components');

    Route::get('/performance', function () {
        return view('shared::admin.test-performance');
    })->name('performance');
});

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
Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
    // 主要儀表板
    Route::get('/', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/overview', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'overview'])->name('admin.overview');
    Route::get('/settings', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'settings'])->name('admin.settings');

    // 側邊欄選單對應的路由
    Route::get('/widgets', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'widgets'])->name('admin.widgets');
    Route::get('/layout-options', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'layoutOptions'])->name('admin.layout-options');
    Route::get('/charts', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'charts'])->name('admin.charts');
    Route::get('/ui-elements', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'uiElements'])->name('admin.ui-elements');
    Route::get('/forms', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'forms'])->name('admin.forms');
    Route::get('/tables', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'tables'])->name('admin.tables');
    Route::get('/calendar', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'calendar'])->name('admin.calendar');
    Route::get('/gallery', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'gallery'])->name('admin.gallery');
    Route::get('/kanban-board', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'kanbanBoard'])->name('admin.kanban-board');
    Route::get('/mailbox', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'mailbox'])->name('admin.mailbox');
    Route::get('/pages', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'pages'])->name('admin.pages');
    Route::get('/extras', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'extras'])->name('admin.extras');
    Route::get('/search', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'search'])->name('admin.search');
    Route::get('/tabbed-iframe', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'tabbedIframe'])->name('admin.tabbed-iframe');
    Route::get('/documentation', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'documentation'])->name('admin.documentation');
    Route::get('/multi-level-example', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'multiLevelExample'])->name('admin.multi-level-example');
    Route::get('/labels', [\Modules\Shared\Presentation\Controllers\AdminController::class, 'labels'])->name('admin.labels');

    // 用戶管理模組路由
    Route::prefix('users')->name('admin.users.')->middleware('permission:usermanagement.view')->group(function () {
        Route::get('/', [\Modules\UserManagement\Http\Controllers\UserManagementController::class, 'index'])->name('index');
        Route::get('/create', [\Modules\UserManagement\Http\Controllers\UserManagementController::class, 'create'])->name('create')->middleware('permission:usermanagement.create');
        Route::post('/', [\Modules\UserManagement\Http\Controllers\UserManagementController::class, 'store'])->name('store')->middleware('permission:usermanagement.create');
        Route::get('/{id}', [\Modules\UserManagement\Http\Controllers\UserManagementController::class, 'show'])->name('show')->middleware('permission:usermanagement.view');
        Route::get('/{id}/edit', [\Modules\UserManagement\Http\Controllers\UserManagementController::class, 'edit'])->name('edit')->middleware('permission:usermanagement.update');
        Route::put('/{id}', [\Modules\UserManagement\Http\Controllers\UserManagementController::class, 'update'])->name('update')->middleware('permission:usermanagement.update');
        Route::delete('/{id}', [\Modules\UserManagement\Http\Controllers\UserManagementController::class, 'destroy'])->name('destroy')->middleware('permission:usermanagement.delete');
    });

    // 角色管理路由
    Route::prefix('roles')->name('admin.roles.')->middleware('permission:usermanagement.view')->group(function () {
        Route::get('/', [\Modules\UserManagement\Http\Controllers\RoleController::class, 'index'])->name('index');
        Route::get('/create', [\Modules\UserManagement\Http\Controllers\RoleController::class, 'create'])->name('create')->middleware('permission:usermanagement.create');
        Route::post('/', [\Modules\UserManagement\Http\Controllers\RoleController::class, 'store'])->name('store')->middleware('permission:usermanagement.create');
        Route::get('/{id}/edit', [\Modules\UserManagement\Http\Controllers\RoleController::class, 'edit'])->name('edit')->middleware('permission:usermanagement.update');
        Route::put('/{id}', [\Modules\UserManagement\Http\Controllers\RoleController::class, 'update'])->name('update')->middleware('permission:usermanagement.update');
        Route::delete('/{id}', [\Modules\UserManagement\Http\Controllers\RoleController::class, 'destroy'])->name('destroy')->middleware('permission:usermanagement.delete');
    });

    // 權限管理路由
    Route::prefix('permissions')->name('admin.permissions.')->middleware('permission:usermanagement.view')->group(function () {
        Route::get('/', [\Modules\UserManagement\Http\Controllers\PermissionController::class, 'index'])->name('index');
        Route::get('/create', [\Modules\UserManagement\Http\Controllers\PermissionController::class, 'create'])->name('create')->middleware('permission:usermanagement.create');
        Route::post('/', [\Modules\UserManagement\Http\Controllers\PermissionController::class, 'store'])->name('store')->middleware('permission:usermanagement.create');
        Route::get('/{id}/edit', [\Modules\UserManagement\Http\Controllers\PermissionController::class, 'edit'])->name('edit')->middleware('permission:usermanagement.update');
        Route::put('/{id}', [\Modules\UserManagement\Http\Controllers\PermissionController::class, 'update'])->name('update')->middleware('permission:usermanagement.update');
        Route::delete('/{id}', [\Modules\UserManagement\Http\Controllers\PermissionController::class, 'destroy'])->name('destroy')->middleware('permission:usermanagement.delete');
        Route::get('/batch/create', [\Modules\UserManagement\Http\Controllers\PermissionController::class, 'batchCreate'])->name('batch.create')->middleware('permission:usermanagement.create');
        Route::post('/batch', [\Modules\UserManagement\Http\Controllers\PermissionController::class, 'batchStore'])->name('batch.store')->middleware('permission:usermanagement.create');
    });

    // 校區管理模組路由
    Route::prefix('campuses')->name('admin.campuses.')->middleware('permission:campusmanagement.view')->group(function () {
        Route::get('/', [\Modules\CampusManagement\Http\Controllers\CampusController::class, 'index'])->name('index');
        Route::get('/create', [\Modules\CampusManagement\Http\Controllers\CampusController::class, 'create'])->name('create')->middleware('permission:campusmanagement.create');
        Route::post('/', [\Modules\CampusManagement\Http\Controllers\CampusController::class, 'store'])->name('store')->middleware('permission:campusmanagement.create');
        Route::get('/{id}', [\Modules\CampusManagement\Http\Controllers\CampusController::class, 'show'])->name('show')->middleware('permission:campusmanagement.view');
        Route::get('/{id}/edit', [\Modules\CampusManagement\Http\Controllers\CampusController::class, 'edit'])->name('edit')->middleware('permission:campusmanagement.update');
        Route::put('/{id}', [\Modules\CampusManagement\Http\Controllers\CampusController::class, 'update'])->name('update')->middleware('permission:campusmanagement.update');
        Route::delete('/{id}', [\Modules\CampusManagement\Http\Controllers\CampusController::class, 'destroy'])->name('destroy')->middleware('permission:campusmanagement.delete');
        Route::post('/{id}/activate', [\Modules\CampusManagement\Http\Controllers\CampusController::class, 'activate'])->name('activate')->middleware('permission:campusmanagement.update');
        Route::post('/{id}/deactivate', [\Modules\CampusManagement\Http\Controllers\CampusController::class, 'deactivate'])->name('deactivate')->middleware('permission:campusmanagement.update');
    });

    // 課程管理模組路由
    Route::prefix('courses')->name('admin.courses.')->middleware('permission:coursemanagement.view')->group(function () {
        Route::get('/', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'index'])->name('index');
        Route::get('/create', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'create'])->name('create')->middleware('permission:coursemanagement.create');
        Route::post('/', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'store'])->name('store')->middleware('permission:coursemanagement.create');
        Route::get('/{id}', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'show'])->name('show')->middleware('permission:coursemanagement.view');
        Route::get('/{id}/edit', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'edit'])->name('edit')->middleware('permission:coursemanagement.update');
        Route::put('/{id}', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'update'])->name('update')->middleware('permission:coursemanagement.update');
        Route::delete('/{id}', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'destroy'])->name('destroy')->middleware('permission:coursemanagement.delete');

        // 課程排程路由
        Route::prefix('{courseId}/schedule')->name('schedule.')->middleware('permission:coursemanagement.schedule')->group(function () {
            Route::get('/', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'showSchedule'])->name('show');
            Route::post('/', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'createSchedule'])->name('create');
            Route::put('/{scheduleId}', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'updateSchedule'])->name('update');
            Route::delete('/{scheduleId}', [\Modules\CourseManagement\Http\Controllers\CourseController::class, 'deleteSchedule'])->name('delete');
        });
    });

    // 出勤管理模組路由
    Route::prefix('attendance')->name('admin.attendance.')->middleware('permission:attendancemanagement.view')->group(function () {
        Route::get('/', [\Modules\AttendanceManagement\Http\Controllers\AttendanceController::class, 'index'])->name('index');
        Route::get('/mark', [\Modules\AttendanceManagement\Http\Controllers\AttendanceController::class, 'markAttendance'])->name('mark')->middleware('permission:attendancemanagement.mark');
        Route::post('/mark', [\Modules\AttendanceManagement\Http\Controllers\AttendanceController::class, 'storeAttendance'])->name('store')->middleware('permission:attendancemanagement.mark');
        Route::get('/reports', [\Modules\AttendanceManagement\Http\Controllers\AttendanceController::class, 'reports'])->name('reports')->middleware('permission:attendancemanagement.view');
    });

    // 財務管理模組路由
    Route::prefix('financial')->name('admin.financial.')->middleware('permission:financialmanagement.view')->group(function () {
        Route::get('/', [\Modules\FinancialManagement\Http\Controllers\FinancialController::class, 'index'])->name('index');
        Route::get('/payments', [\Modules\FinancialManagement\Http\Controllers\FinancialController::class, 'payments'])->name('payments')->middleware('permission:financialmanagement.view');
        Route::get('/reports', [\Modules\FinancialManagement\Http\Controllers\FinancialController::class, 'reports'])->name('reports')->middleware('permission:financialmanagement.view');
        Route::post('/payments', [\Modules\FinancialManagement\Http\Controllers\FinancialController::class, 'storePayment'])->name('payments.store')->middleware('permission:financialmanagement.create');
    });

    // 報表模組路由
    Route::prefix('reports')->name('admin.reports.')->middleware('permission:reporting.view')->group(function () {
        Route::get('/', [\Modules\Reporting\Http\Controllers\ReportingController::class, 'index'])->name('index');
        Route::get('/attendance', [\Modules\Reporting\Http\Controllers\ReportingController::class, 'attendance'])->name('attendance');
        Route::get('/financial', [\Modules\Reporting\Http\Controllers\ReportingController::class, 'financial'])->name('financial');
        Route::get('/courses', [\Modules\Reporting\Http\Controllers\ReportingController::class, 'courses'])->name('courses');
        Route::get('/export/{type}', [\Modules\Reporting\Http\Controllers\ReportingController::class, 'export'])->name('export')->middleware('permission:reporting.export');
    });

    // 系統管理模組路由
    Route::prefix('system')->name('admin.system.')->middleware('permission:systemadministration.view')->group(function () {
        Route::get('/', [\Modules\SystemAdministration\Http\Controllers\SystemAdministrationController::class, 'index'])->name('index');
        Route::get('/config', [\Modules\SystemAdministration\Http\Controllers\SystemAdministrationController::class, 'config'])->name('config')->middleware('permission:systemadministration.view');
        Route::get('/backup', [\Modules\SystemAdministration\Http\Controllers\SystemAdministrationController::class, 'backup'])->name('backup')->middleware('permission:systemadministration.backup');
        Route::post('/backup', [\Modules\SystemAdministration\Http\Controllers\SystemAdministrationController::class, 'createBackup'])->name('backup.create')->middleware('permission:systemadministration.backup');
    });

    // 測試頁面路由（開發環境）
    if (config('app.debug')) {
        Route::get('/test', function () {
            return view('shared::admin.test');
        })->name('admin.test');

        Route::get('/logout-test', function () {
            return view('shared::admin.logout-test');
        })->name('admin.logout-test');
    }
});
