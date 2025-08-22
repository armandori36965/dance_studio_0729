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
     * 顯示權限詳情（彈跳視窗）
     */
    public function showModal(int $id): View
    {
        $query = new \Modules\UserManagement\Application\Queries\GetPermissionQuery(
            new \Modules\UserManagement\Domain\ValueObjects\PermissionId($id)
        );
        $permission = $this->queryBus->handle($query);

        if (!$permission) {
            abort(404, '權限不存在');
        }

        return view('usermanagement::permissions.show-modal', compact('permission'));
    }

    /**
     * 顯示創建權限表單（彈跳視窗）
     */
    public function createModal(): View
    {
        return view('usermanagement::permissions.create-modal');
    }

    /**
     * 顯示編輯權限表單（彈跳視窗）
     */
    public function editModal(int $id): View
    {
        $query = new \Modules\UserManagement\Application\Queries\GetPermissionQuery(
            new \Modules\UserManagement\Domain\ValueObjects\PermissionId($id)
        );
        $permission = $this->queryBus->handle($query);

        if (!$permission) {
            abort(404, '權限不存在');
        }

        return view('usermanagement::permissions.edit-modal', compact('permission'));
    }

    /**
     * 儲存新權限（彈跳視窗）
     */
    public function storeModal(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'module' => 'required|string|max:100',
            'guard_name' => 'required|string|max:100'
        ]);

        try {
            $command = new \Modules\UserManagement\Application\Commands\CreatePermissionCommand(
                new \Modules\UserManagement\Domain\ValueObjects\PermissionName($request->name),
                new \Modules\UserManagement\Domain\ValueObjects\PermissionDisplayName($request->display_name),
                $request->description,
                $request->module,
                $request->guard_name
            );

            $permission = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '權限創建成功',
                'permission' => $permission
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '權限創建失敗: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * 更新權限（彈跳視窗）
     */
    public function updateModal(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'module' => 'required|string|max:100',
            'guard_name' => 'required|string|max:100'
        ]);

        try {
            $command = new \Modules\UserManagement\Application\Commands\UpdatePermissionCommand(
                new \Modules\UserManagement\Domain\ValueObjects\PermissionId($id),
                new \Modules\UserManagement\Domain\ValueObjects\PermissionName($request->name),
                new \Modules\UserManagement\Domain\ValueObjects\PermissionDisplayName($request->display_name),
                $request->description,
                $request->module,
                $request->guard_name
            );

            $permission = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '權限更新成功',
                'permission' => $permission
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '權限更新失敗: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * 批量刪除權限
     */
    public function batchDelete(Request $request): JsonResponse
    {
        $request->validate([
            'permission_ids' => 'required|array',
            'permission_ids.*' => 'integer|exists:permissions,id'
        ]);

        try {
            $command = new \Modules\UserManagement\Application\Commands\BatchDeletePermissionsCommand($request->permission_ids);
            $result = $this->commandBus->dispatch($command);

            $message = "成功刪除 {$result['deleted_count']} 個權限";
            if (!empty($result['failed_permissions'])) {
                $message .= "，{$result['failed_permissions']} 個權限刪除失敗";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'result' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '批量刪除權限失敗: ' . $e->getMessage()
            ], 422);
        }
    }



    /**
     * 刪除指定權限
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $command = new \Modules\UserManagement\Application\Commands\DeletePermissionCommand(
                new \Modules\UserManagement\Domain\ValueObjects\PermissionId($id)
            );
            $this->commandBus->dispatch($command);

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
        $query = new \Modules\UserManagement\Application\Queries\ListPermissionsQuery();
        $permissions = $this->queryBus->handle($query);
        return response()->json(PermissionResource::collection($permissions));
    }

    /**
     * API: 獲取指定權限
     */
    public function apiShow(int $id): JsonResponse
    {
        $query = new \Modules\UserManagement\Application\Queries\GetPermissionQuery(
            new \Modules\UserManagement\Domain\ValueObjects\PermissionId($id)
        );
        $permission = $this->queryBus->handle($query);

        if (!$permission) {
            abort(404, '權限不存在');
        }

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
