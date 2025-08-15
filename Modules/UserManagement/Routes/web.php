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
Route::get('usermanagement', function () {
    return response()->json([
        'message' => 'UserManagement 模組正常運作',
        'timestamp' => now(),
        'module' => 'UserManagement',
        'status' => 'active'
    ]);
})->name('usermanagement.status');

// 模組首頁視圖路由
Route::get('usermanagement/dashboard', function () {
    return view('usermanagement::dashboard', [
        'title' => '用戶管理系統',
        'module' => 'UserManagement',
        'status' => 'active'
    ]);
})->name('usermanagement.dashboard');

Route::middleware(['usermanagement.permission'])->group(function () {
    // 用戶管理路由 - 使用 users 作為資源名稱避免衝突
    Route::resource('usermanagement/users', UserManagementController::class)->names('usermanagement.users');
    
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
