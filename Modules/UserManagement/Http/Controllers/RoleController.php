<?php

namespace Modules\UserManagement\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Modules\Shared\Infrastructure\Bus\CommandBus;
use Modules\Shared\Infrastructure\Bus\QueryBus;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\UserManagement\Http\Resources\RoleResource;

/**
 * 角色管理控制器
 */
class RoleController extends BaseController
{
    public function __construct(
        CommandBus $commandBus,
        QueryBus $queryBus,
        EventBus $eventBus,
        PermissionService $permissionService,
        private readonly NotificationService $notificationService
    ) {
        parent::__construct($commandBus, $queryBus, $eventBus, $permissionService);
    }

    /**
     * 顯示角色列表
     */
    public function index(): View
    {
        $roles = Role::withCount('users')->with('permissions')->get();
        return view('usermanagement::roles.index', compact('roles'));
    }

    /**
     * 顯示創建角色表單
     */
    public function create(): View
    {
        $permissions = Permission::all()->groupBy('module');
        return view('usermanagement::roles.create', compact('permissions'));
    }

    /**
     * 儲存新角色
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            $role = Role::create([
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
            ]);

            if ($request->has('permissions')) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $role->syncPermissions($permissions);
            }

            $this->notificationService->success('角色創建成功');
            return redirect()->route('usermanagement.roles.index');
        } catch (\Exception $e) {
            $this->notificationService->error('角色創建失敗: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * 顯示指定角色
     */
    public function show(int $id): View
    {
        $role = Role::with('permissions', 'users')->findOrFail($id);
        return view('usermanagement::roles.show', compact('role'));
    }

    /**
     * 顯示編輯角色表單
     */
    public function edit(int $id): View
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::all()->groupBy('module');
        return view('usermanagement::roles.edit', compact('role', 'permissions'));
    }

    /**
     * 更新指定角色
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $role = Role::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            $role->update([
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
            ]);

            if ($request->has('permissions')) {
                $permissions = Permission::whereIn('id', $request->permissions)->get();
                $role->syncPermissions($permissions);
            } else {
                $role->syncPermissions([]);
            }

            $this->notificationService->success('角色更新成功');
            return redirect()->route('usermanagement.roles.index');
        } catch (\Exception $e) {
            $this->notificationService->error('角色更新失敗: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * 刪除指定角色
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $role = Role::findOrFail($id);
            
            // 檢查是否有用戶使用此角色
            if ($role->users()->count() > 0) {
                $this->notificationService->error('無法刪除角色：仍有用戶使用此角色');
                return back();
            }

            $role->delete();
            $this->notificationService->success('角色刪除成功');
            return redirect()->route('usermanagement.roles.index');
        } catch (\Exception $e) {
            $this->notificationService->error('角色刪除失敗: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * API: 獲取角色列表
     */
    public function apiIndex(): JsonResponse
    {
        $roles = Role::withCount('users')->with('permissions')->get();
        return response()->json(RoleResource::collection($roles));
    }

    /**
     * API: 獲取指定角色
     */
    public function apiShow(int $id): JsonResponse
    {
        $role = Role::with('permissions', 'users')->findOrFail($id);
        return response()->json(new RoleResource($role));
    }
}
