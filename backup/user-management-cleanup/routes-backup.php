<?php

use Illuminate\Support\Facades\Route;
use Modules\UserManagement\Http\Controllers\UserManagementController;
use Modules\UserManagement\Http\Controllers\RoleController;
use Modules\UserManagement\Http\Controllers\PermissionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// 模組狀態檢查路由 - 不需要權限檢查
Route::get('usermanagement/status', function () {
    return response()->json([
        'message' => 'UserManagement 模組正常運作',
        'timestamp' => now(),
        'module' => 'UserManagement',
        'status' => 'active'
    ]);
})->name('usermanagement.status');

// 模組主頁面路由 - 指向新的 index.blade.php
Route::get('usermanagement', function () {
    // 獲取統計數據
    $stats = [
        'total_users' => \Modules\UserManagement\Infrastructure\Models\User::count(),
        'active_users' => \Modules\UserManagement\Infrastructure\Models\User::where('status', 'active')->count(),
        'total_roles' => \Spatie\Permission\Models\Role::count(),
        'total_permissions' => \Spatie\Permission\Models\Permission::count(),
    ];

    // 獲取用戶數據 - 移除 take(12) 限制，顯示所有用戶
    $users = \Modules\UserManagement\Infrastructure\Models\User::with('roles')
        ->orderBy('created_at', 'desc')
        ->get();

    // 獲取角色數據 - 移除 take(12) 限制，顯示所有角色
    $roles = \Spatie\Permission\Models\Role::withCount('users')
        ->with('permissions')
        ->orderBy('created_at', 'desc')
        ->get();

    // 獲取權限數據 - 移除 take(12) 限制，顯示所有權限
    $permissions = \Spatie\Permission\Models\Permission::with('roles')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('usermanagement::index', compact('stats', 'users', 'roles', 'permissions'));
})->name('usermanagement.index');

// 模組首頁視圖路由
Route::get('usermanagement/dashboard', function () {
    // 獲取最近註冊的用戶（模擬資料）
    $recentUsers = [
        [
            'name' => '張三',
            'email' => 'zhangsan@example.com',
            'created_at' => '2024-01-15 10:30:00'
        ],
        [
            'name' => '李四',
            'email' => 'lisi@example.com',
            'created_at' => '2024-01-14 14:20:00'
        ],
        [
            'name' => '王五',
            'email' => 'wangwu@example.com',
            'created_at' => '2024-01-13 09:15:00'
        ]
    ];

    return view('usermanagement::dashboard', [
        'title' => '用戶管理系統',
        'module' => 'UserManagement',
        'status' => 'active',
        'recentUsers' => $recentUsers
    ]);
})->name('usermanagement.dashboard');

Route::middleware(['usermanagement.permission'])->group(function () {
    // 用戶管理路由 - 使用 users 作為資源名稱避免衝突
    Route::resource('usermanagement/users', UserManagementController::class)->names([
        'index' => 'usermanagement.users.index',
        'create' => 'usermanagement.users.create',
        'show' => 'usermanagement.users.show',
        'edit' => 'usermanagement.users.edit',
    ])->only(['index', 'create', 'show', 'edit']);

    // 角色分配路由
    Route::post('usermanagement/users/assign-role', [UserManagementController::class, 'assignRole'])
        ->name('usermanagement.users.assign-role')
        ->middleware('usermanagement.permission:usermanagement.assign_role');

    // 角色管理路由
    Route::resource('usermanagement/roles', RoleController::class)->names('usermanagement.roles');

    // 權限管理路由
    Route::resource('usermanagement/permissions', PermissionController::class)->names('usermanagement.permissions');

    // 批量創建權限路由
    Route::get('usermanagement/permissions/batch/create', [PermissionController::class, 'batchCreate'])
        ->name('usermanagement.permissions.batch-create');
    Route::post('usermanagement/permissions/batch', [PermissionController::class, 'batchStore'])
        ->name('usermanagement.permissions.batch-store');
});

Route::middleware(['usermanagement.permission', 'usermanagement.validation'])->group(function () {
    Route::post('usermanagement/users', [UserManagementController::class, 'store'])
        ->name('usermanagement.users.store')
        ->middleware('usermanagement.permission:usermanagement.create');

    Route::put('usermanagement/users/{id}', [UserManagementController::class, 'update'])
        ->name('usermanagement.users.update')
        ->middleware('usermanagement.permission:usermanagement.update');

    Route::delete('usermanagement/users/{id}', [UserManagementController::class, 'destroy'])
        ->name('usermanagement.users.destroy')
        ->middleware('usermanagement.permission:usermanagement.delete');
});
