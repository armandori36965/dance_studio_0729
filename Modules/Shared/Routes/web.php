<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Shared Module Routes
|--------------------------------------------------------------------------
|
| 這裡定義 Shared 模組的路由
|
*/

// 模組管理路由（使用不同的路徑避免衝突）
Route::prefix('modules')->group(function () {
    // 用戶管理模組路由
    Route::prefix('users')->group(function () {
        Route::get('/', function () {
            return '<h1>用戶管理</h1><p>用戶列表功能</p><a href="/dashboard">返回儀表板</a>';
        })->name('usermanagement.users.index');
        
        Route::get('/create', function () {
            return '<h1>新增用戶</h1><p>新增用戶功能</p><a href="/modules/users">返回用戶列表</a>';
        })->name('usermanagement.users.create');
        
        Route::get('/{id}', function ($id) {
            return "<h1>用戶詳情</h1><p>用戶 ID: {$id}</p><a href='/modules/users'>返回用戶列表</a>";
        })->name('usermanagement.users.show');
        
        Route::get('/{id}/edit', function ($id) {
            return "<h1>編輯用戶</h1><p>編輯用戶 ID: {$id}</p><a href='/modules/users'>返回用戶列表</a>";
        })->name('usermanagement.users.edit');
    });
    
    // 課程管理模組路由
    Route::prefix('courses')->group(function () {
        Route::get('/', function () {
            return '<h1>課程管理</h1><p>課程列表功能</p><a href="/dashboard">返回儀表板</a>';
        })->name('coursemanagement.courses.index');
        
        Route::get('/create', function () {
            return '<h1>新增課程</h1><p>新增課程功能</p><a href="/modules/courses">返回課程列表</a>';
        })->name('coursemanagement.courses.create');
    });
    
    // 校區管理模組路由
    Route::prefix('campuses')->group(function () {
        Route::get('/', function () {
            return '<h1>校區管理</h1><p>校區列表功能</p><a href="/dashboard">返回儀表板</a>';
        })->name('campusmanagement.campuses.index');
        
        Route::get('/create', function () {
            return '<h1>新增校區</h1><p>新增校區功能</p><a href="/modules/campuses">返回校區列表</a>';
        })->name('campusmanagement.campuses.create');
    });
    
    // 出勤管理模組路由
    Route::prefix('attendance')->group(function () {
        Route::get('/', function () {
            return '<h1>出勤管理</h1><p>出勤記錄功能</p><a href="/dashboard">返回儀表板</a>';
        })->name('attendancemanagement.attendance.index');
        
        Route::get('/mark', function () {
            return '<h1>點名</h1><p>點名功能</p><a href="/modules/attendance">返回出勤記錄</a>';
        })->name('attendancemanagement.attendance.mark');
    });
    
    // 財務管理模組路由
    Route::prefix('finance')->group(function () {
        Route::get('/', function () {
            return '<h1>財務管理</h1><p>財務記錄功能</p><a href="/dashboard">返回儀表板</a>';
        })->name('financialmanagement.finance.index');
        
        Route::get('/reports', function () {
            return '<h1>財務報表</h1><p>財務報表功能</p><a href="/modules/finance">返回財務管理</a>';
        })->name('financialmanagement.finance.reports');
    });
    
    // 系統管理模組路由
    Route::prefix('system')->group(function () {
        Route::get('/settings', function () {
            return '<h1>系統設定</h1><p>系統設定功能</p><a href="/dashboard">返回儀表板</a>';
        })->name('systemadministration.system.settings');
        
        Route::get('/logs', function () {
            return '<h1>系統日誌</h1><p>系統日誌功能</p><a href="/dashboard">返回儀表板</a>';
        })->name('systemadministration.system.logs');
    });
});
