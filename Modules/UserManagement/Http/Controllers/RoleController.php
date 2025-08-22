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
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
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
     * 顯示角色詳情（彈跳視窗）
     */
    public function showModal(int $id): View
    {
        $query = new \Modules\UserManagement\Application\Queries\GetRoleQuery(
            new \Modules\UserManagement\Domain\ValueObjects\RoleId($id)
        );
        $role = $this->queryBus->handle($query);

        if (!$role) {
            abort(404, '角色不存在');
        }

        return view('usermanagement::roles.show-modal', compact('role'));
    }

    /**
     * 顯示創建角色表單（彈跳視窗）
     */
    public function createModal(): View
    {
        $query = new \Modules\UserManagement\Application\Queries\GetAvailablePermissionsQuery();
        $permissions = $this->queryBus->handle($query);

        return view('usermanagement::roles.create-modal', compact('permissions'));
    }

    /**
     * 顯示編輯角色表單（彈跳視窗）
     */
    public function editModal(int $id): View
    {
        $roleQuery = new \Modules\UserManagement\Application\Queries\GetRoleQuery(
            new \Modules\UserManagement\Domain\ValueObjects\RoleId($id)
        );
        $role = $this->queryBus->handle($roleQuery);

        if (!$role) {
            abort(404, '角色不存在');
        }

        $permissionsQuery = new \Modules\UserManagement\Application\Queries\GetAvailablePermissionsQuery();
        $permissions = $this->queryBus->handle($permissionsQuery);

        return view('usermanagement::roles.edit-modal', compact('role', 'permissions'));
    }

    /**
     * 儲存新角色（彈跳視窗）
     */
    public function storeModal(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            $command = new \Modules\UserManagement\Application\Commands\CreateRoleCommand(
                new \Modules\UserManagement\Domain\ValueObjects\RoleName($request->name),
                new \Modules\UserManagement\Domain\ValueObjects\RoleDisplayName($request->display_name),
                $request->description,
                $request->permissions ?? []
            );

            $role = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '角色創建成功',
                'role' => $role
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '角色創建失敗: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * 更新角色（彈跳視窗）
     */
    public function updateModal(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            $command = new \Modules\UserManagement\Application\Commands\UpdateRoleCommand(
                new \Modules\UserManagement\Domain\ValueObjects\RoleId($id),
                new \Modules\UserManagement\Domain\ValueObjects\RoleName($request->name),
                new \Modules\UserManagement\Domain\ValueObjects\RoleDisplayName($request->display_name),
                $request->description,
                $request->permissions ?? []
            );

            $role = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '角色更新成功',
                'role' => $role
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '角色更新失敗: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * 批量刪除角色
     */
    public function batchDelete(Request $request): JsonResponse
    {
        $request->validate([
            'role_ids' => 'required|array',
            'role_ids.*' => 'integer|exists:roles,id'
        ]);

        try {
            $command = new \Modules\UserManagement\Application\Commands\BatchDeleteRolesCommand($request->role_ids);
            $result = $this->commandBus->dispatch($command);

            $message = "成功刪除 {$result['deleted_count']} 個角色";
            if (!empty($result['failed_roles'])) {
                $message .= "，{$result['failed_roles']} 個角色刪除失敗";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'result' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '批量刪除角色失敗: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * 批量分配權限給角色
     */
    public function batchAssignPermissions(Request $request): JsonResponse
    {
        $request->validate([
            'role_ids' => 'required|array',
            'role_ids.*' => 'integer|exists:roles,id',
            'permission_ids' => 'required|array',
            'permission_ids.*' => 'integer|exists:permissions,id'
        ]);

        try {
            $command = new \Modules\UserManagement\Application\Commands\BatchAssignPermissionsToRolesCommand(
                $request->role_ids,
                $request->permission_ids
            );
            $result = $this->commandBus->dispatch($command);

            $message = "成功為 {$result['success_count']} 個角色分配權限";
            if (!empty($result['failed_roles'])) {
                $message .= "，{$result['failed_roles']} 個角色分配失敗";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'result' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '批量分配權限失敗: ' . $e->getMessage()
            ], 422);
        }
    }



    /**
     * 刪除指定角色
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $command = new \Modules\UserManagement\Application\Commands\DeleteRoleCommand(
                new \Modules\UserManagement\Domain\ValueObjects\RoleId($id)
            );
            $this->commandBus->dispatch($command);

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
        $query = new \Modules\UserManagement\Application\Queries\ListRolesQuery();
        $roles = $this->queryBus->handle($query);
        return response()->json(RoleResource::collection($roles));
    }

    /**
     * API: 獲取指定角色
     */
    public function apiShow(int $id): JsonResponse
    {
        $query = new \Modules\UserManagement\Application\Queries\GetRoleQuery(
            new \Modules\UserManagement\Domain\ValueObjects\RoleId($id)
        );
        $role = $this->queryBus->handle($query);

        if (!$role) {
            abort(404, '角色不存在');
        }

        return response()->json(new RoleResource($role));
    }
}
