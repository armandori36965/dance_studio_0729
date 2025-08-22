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
    // 使用 CQRS 查詢獲取數據
    $queryBus = app(\Modules\Shared\Application\QueryBus::class);

    // 獲取統計數據
    $statsQuery = new \Modules\UserManagement\Application\Queries\GetUserManagementStatsQuery();
    $stats = $queryBus->handle($statsQuery);

    // 獲取用戶數據 - 直接使用 Eloquent 以支援關聯關係
    $users = \Modules\UserManagement\Infrastructure\Models\User::with('roles')
        ->orderBy('created_at', 'desc')
        ->get();

        // 獲取角色數據 - 直接使用 Eloquent 以支援關聯關係
    $roles = \Spatie\Permission\Models\Role::withCount('users')
        ->with('permissions')
        ->orderBy('created_at', 'desc')
        ->get();

    // 獲取權限數據 - 直接使用 Eloquent 以支援關聯關係
    $permissions = \Spatie\Permission\Models\Permission::with('roles')
        ->orderBy('created_at', 'desc')
        ->get();

    // 獲取最近用戶
    $recentUsersQuery = new \Modules\UserManagement\Application\Queries\GetRecentUsersQuery();
    $recentUsers = $queryBus->handle($recentUsersQuery);

    return view('usermanagement::index', compact('stats', 'users', 'roles', 'permissions', 'recentUsers'));
})->name('usermanagement.index');

// 重定向路由 - 將舊的分離頁面重定向到主頁面對應分頁
Route::get('usermanagement/users', function () {
    return redirect()->route('usermanagement.index', ['tab' => 'users']);
})->name('usermanagement.users.index');

Route::get('usermanagement/roles', function () {
    return redirect()->route('usermanagement.index', ['tab' => 'roles']);
})->name('usermanagement.roles.index');

Route::get('usermanagement/permissions', function () {
    return redirect()->route('usermanagement.index', ['tab' => 'permissions']);
})->name('usermanagement.permissions.index');

// 儀表板路由重定向到主頁面
Route::get('usermanagement/dashboard', function () {
    return redirect()->route('usermanagement.index');
})->name('usermanagement.dashboard');

Route::middleware(['usermanagement.permission'])->group(function () {
    // 用戶管理彈跳視窗路由
    Route::get('usermanagement/users/create/modal', [UserManagementController::class, 'createModal'])
        ->name('usermanagement.users.create-modal');
    Route::get('usermanagement/users/{id}/edit/modal', [UserManagementController::class, 'editModal'])
        ->name('usermanagement.users.edit-modal');
    Route::get('usermanagement/users/{id}/show/modal', [UserManagementController::class, 'showModal'])
        ->name('usermanagement.users.show-modal');

    // 角色分配路由
    Route::post('usermanagement/users/assign-role', [UserManagementController::class, 'assignRole'])
        ->name('usermanagement.users.assign-role')
        ->middleware('usermanagement.permission:usermanagement.assign_role');

    // 角色管理彈跳視窗路由
    Route::get('usermanagement/roles/create/modal', [RoleController::class, 'createModal'])
        ->name('usermanagement.roles.create-modal');
    Route::get('usermanagement/roles/{id}/edit/modal', [RoleController::class, 'editModal'])
        ->name('usermanagement.roles.edit-modal');
    Route::get('usermanagement/roles/{id}/show/modal', [RoleController::class, 'showModal'])
        ->name('usermanagement.roles.show-modal');
    Route::post('usermanagement/roles/modal', [RoleController::class, 'storeModal'])
        ->name('usermanagement.roles.store-modal');
    Route::put('usermanagement/roles/{id}/modal', [RoleController::class, 'updateModal'])
        ->name('usermanagement.roles.update-modal');

    // 角色批量操作路由
    Route::post('usermanagement/roles/batch/delete', [RoleController::class, 'batchDelete'])
        ->name('usermanagement.roles.batch-delete');
    Route::post('usermanagement/roles/batch/assign-permissions', [RoleController::class, 'batchAssignPermissions'])
        ->name('usermanagement.roles.batch-assign-permissions');

    // 權限管理彈跳視窗路由
    Route::get('usermanagement/permissions/create/modal', [PermissionController::class, 'createModal'])
        ->name('usermanagement.permissions.create-modal');
    Route::get('usermanagement/permissions/{id}/edit/modal', [PermissionController::class, 'editModal'])
        ->name('usermanagement.permissions.edit-modal');
    Route::get('usermanagement/permissions/{id}/show/modal', [PermissionController::class, 'showModal'])
        ->name('usermanagement.permissions.show-modal');
    Route::post('usermanagement/permissions/modal', [PermissionController::class, 'storeModal'])
        ->name('usermanagement.permissions.store-modal');
    Route::put('usermanagement/permissions/{id}/modal', [PermissionController::class, 'updateModal'])
        ->name('usermanagement.permissions.update-modal');

    // 權限批量操作路由
    Route::post('usermanagement/permissions/batch/delete', [PermissionController::class, 'batchDelete'])
        ->name('usermanagement.permissions.batch-delete');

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

    // 彈跳視窗表單提交路由
    Route::post('usermanagement/users/modal', [UserManagementController::class, 'storeModal'])
        ->name('usermanagement.users.store-modal')
        ->middleware('usermanagement.permission:usermanagement.create');

    Route::put('usermanagement/users/{id}/modal', [UserManagementController::class, 'updateModal'])
        ->name('usermanagement.users.update-modal')
        ->middleware('usermanagement.permission:usermanagement.update');

    // 批量操作路由
    Route::post('usermanagement/users/batch/status', [UserManagementController::class, 'batchUpdateStatus'])
        ->name('usermanagement.users.batch-status')
        ->middleware('usermanagement.permission:usermanagement.update');

    Route::post('usermanagement/users/batch/role', [UserManagementController::class, 'batchAssignRole'])
        ->name('usermanagement.users.batch-role')
        ->middleware('usermanagement.permission:usermanagement.assign_role');

    Route::post('usermanagement/users/batch/delete', [UserManagementController::class, 'batchDelete'])
        ->name('usermanagement.users.batch-delete')
        ->middleware('usermanagement.permission:usermanagement.delete');

    // 數據導出路由
    Route::get('usermanagement/users/export/excel', [UserManagementController::class, 'exportExcel'])
        ->name('usermanagement.users.export-excel')
        ->middleware('usermanagement.permission:usermanagement.view');

    Route::get('usermanagement/users/export/pdf', [UserManagementController::class, 'exportPdf'])
        ->name('usermanagement.users.export-pdf')
        ->middleware('usermanagement.permission:usermanagement.view');

    Route::get('usermanagement/users/export/csv', [UserManagementController::class, 'exportCsv'])
        ->name('usermanagement.users.export-csv')
        ->middleware('usermanagement.permission:usermanagement.view');
});
