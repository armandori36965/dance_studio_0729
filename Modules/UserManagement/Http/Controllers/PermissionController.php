<?php

namespace Modules\UserManagement\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\UserManagement\Http\Resources\PermissionResource;

/**
 * 權限管理控制器
 */
class PermissionController extends BaseController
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
     * 顯示權限列表
     */
    public function index(): View
    {
        $permissions = Permission::withCount(['roles', 'users'])->get()->groupBy('module');
        return view('usermanagement::permissions.index', compact('permissions'));
    }

    /**
     * 顯示創建權限表單
     */
    public function create(): View
    {
        $modules = [
            'usermanagement' => '用戶管理',
            'campusmanagement' => '校區管理',
            'coursemanagement' => '課程管理',
            'attendancemanagement' => '出勤管理',
            'financialmanagement' => '財務管理',
            'systemadministration' => '系統管理'
        ];
        return view('usermanagement::permissions.create', compact('modules'));
    }

    /**
     * 儲存新權限
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'module' => 'required|string|max:100',
            'guard_name' => 'required|string|max:100'
        ]);

        try {
            $permission = Permission::create([
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
                'module' => $request->module,
                'guard_name' => $request->guard_name,
            ]);

            $this->notificationService->success('權限創建成功');
            return redirect()->route('usermanagement.permissions.index');
        } catch (\Exception $e) {
            $this->notificationService->error('權限創建失敗: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * 顯示指定權限
     */
    public function show(int $id): View
    {
        $permission = Permission::with(['roles', 'users'])->findOrFail($id);
        return view('usermanagement::permissions.show', compact('permission'));
    }

    /**
     * 顯示編輯權限表單
     */
    public function edit(int $id): View
    {
        $permission = Permission::findOrFail($id);
        $modules = [
            'usermanagement' => '用戶管理',
            'campusmanagement' => '校區管理',
            'coursemanagement' => '課程管理',
            'attendancemanagement' => '出勤管理',
            'financialmanagement' => '財務管理',
            'systemadministration' => '系統管理'
        ];
        return view('usermanagement::permissions.edit', compact('permission', 'modules'));
    }

    /**
     * 更新指定權限
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $permission = Permission::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'module' => 'required|string|max:100',
            'guard_name' => 'required|string|max:100'
        ]);

        try {
            $permission->update([
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
                'module' => $request->module,
                'guard_name' => $request->guard_name,
            ]);

            $this->notificationService->success('權限更新成功');
            return redirect()->route('usermanagement.permissions.index');
        } catch (\Exception $e) {
            $this->notificationService->error('權限更新失敗: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * 刪除指定權限
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $permission = Permission::findOrFail($id);

            // 檢查是否有角色或用戶使用此權限
            if ($permission->roles()->count() > 0 || $permission->users()->count() > 0) {
                $this->notificationService->error('無法刪除權限：仍有角色或用戶使用此權限');
                return back();
            }

            $permission->delete();
            $this->notificationService->success('權限刪除成功');
            return redirect()->route('usermanagement.permissions.index');
        } catch (\Exception $e) {
            $this->notificationService->error('權限刪除失敗: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * API: 獲取權限列表
     */
    public function apiIndex(): JsonResponse
    {
        $permissions = Permission::withCount(['roles', 'users'])->get();
        return response()->json(PermissionResource::collection($permissions));
    }

    /**
     * API: 獲取指定權限
     */
    public function apiShow(int $id): JsonResponse
    {
        $permission = Permission::with(['roles', 'users'])->findOrFail($id);
        return response()->json(new PermissionResource($permission));
    }

    /**
     * 批量創建權限
     */
    public function batchCreate(): View
    {
        $modules = [
            'usermanagement' => '用戶管理',
            'campusmanagement' => '校區管理',
            'coursemanagement' => '課程管理',
            'attendancemanagement' => '出勤管理',
            'financialmanagement' => '財務管理',
            'systemadministration' => '系統管理'
        ];
        return view('usermanagement::permissions.batch-create', compact('modules'));
    }

    /**
     * 執行批量創建權限
     */
    public function batchStore(Request $request): RedirectResponse
    {
        $request->validate([
            'module' => 'required|string|max:100',
            'permissions' => 'required|array',
            'permissions.*.name' => 'required|string|max:255',
            'permissions.*.display_name' => 'required|string|max:255',
            'permissions.*.description' => 'nullable|string|max:500'
        ]);

        try {
            $createdCount = 0;
            foreach ($request->permissions as $permissionData) {
                if (!Permission::where('name', $permissionData['name'])->exists()) {
                    Permission::create([
                        'name' => $permissionData['name'],
                        'display_name' => $permissionData['display_name'],
                        'description' => $permissionData['description'] ?? '',
                        'module' => $request->module,
                        'guard_name' => 'web'
                    ]);
                    $createdCount++;
                }
            }

            $this->notificationService->success("成功創建 {$createdCount} 個權限");
            return redirect()->route('usermanagement.permissions.index');
        } catch (\Exception $e) {
            $this->notificationService->error('批量創建權限失敗: ' . $e->getMessage());
            return back()->withInput();
        }
    }
}
