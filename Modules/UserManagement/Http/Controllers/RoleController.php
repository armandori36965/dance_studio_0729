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
