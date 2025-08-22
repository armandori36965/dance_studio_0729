<?php

namespace Modules\UserManagement\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Modules\UserManagement\Application\Commands\CreateUserCommand;
use Modules\UserManagement\Application\Commands\UpdateUserCommand;
use Modules\UserManagement\Application\Commands\DeleteUserCommand;
use Modules\UserManagement\Application\Commands\AssignRoleCommand;
use Modules\UserManagement\Application\Commands\BatchUpdateUserStatusCommand;
use Modules\UserManagement\Application\Commands\BatchAssignRoleCommand;
use Modules\UserManagement\Application\Commands\BatchDeleteUsersCommand;
use Modules\UserManagement\Application\Queries\GetUserQuery;
use Modules\UserManagement\Application\Queries\ListUsersQuery;
use Modules\UserManagement\Application\Queries\SearchUsersQuery;
use Modules\UserManagement\Application\Queries\GetUserStatsQuery;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Modules\UserManagement\Http\Requests\CreateUserRequest;
use Modules\UserManagement\Http\Requests\UpdateUserRequest;
use Modules\UserManagement\Http\Resources\UserResource;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 用戶管理控制器
 */
class UserManagementController extends BaseController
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
     * 顯示用戶列表
     */
    public function index(Request $request): View
    {
        // 直接使用 Eloquent 分頁，避免複雜的 DTO 轉換
        $users = \Modules\UserManagement\Infrastructure\Models\User::with('roles')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // 獲取統計數據
        $statsQuery = new GetUserStatsQuery();
        $stats = $this->queryBus->handle($statsQuery);

        // 獲取角色列表
        $roles = \Spatie\Permission\Models\Role::all();

        // 獲取權限列表
        $permissions = \Spatie\Permission\Models\Permission::all();

        // 獲取最近用戶（取前5個）
        $recentUsers = $users->take(5);

        return view('usermanagement::index', compact('users', 'stats', 'roles', 'permissions', 'recentUsers'));
    }

    /**
     * 顯示創建用戶表單（彈跳視窗）
     */
    public function createModal(): View
    {
        // 使用 CQRS 查詢獲取角色列表
        $rolesQuery = new \Modules\UserManagement\Application\Queries\ListRolesQuery();
        $roles = $this->queryBus->handle($rolesQuery);

        return view('usermanagement::users.create-modal', compact('roles'));
    }

    /**
     * 儲存新用戶
     */
    public function store(CreateUserRequest $request): RedirectResponse
    {
        try {
            $command = CreateUserCommand::fromArray($request->validated());
            $user = $this->commandBus->dispatch($command);

            $this->notificationService->success(__('usermanagement::users.messages.user_created'));
            return redirect()->route('usermanagement.users.index');
        } catch (\Exception $e) {
            $this->notificationService->error('用戶創建失敗: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * 儲存新用戶（彈跳視窗）
     */
    public function storeModal(CreateUserRequest $request): JsonResponse
    {
        try {
            $command = CreateUserCommand::fromArray($request->validated());
            $user = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '用戶創建成功',
                'reload' => true
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '用戶創建失敗: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * 顯示用戶詳情（彈跳視窗）
     */
    public function showModal(int $id): View
    {
        $query = new GetUserQuery(new \Modules\Shared\Domain\ValueObjects\UserId($id));
        $user = $this->queryBus->handle($query);

        if (!$user) {
            abort(404, '用戶不存在');
        }

        return view('usermanagement::users.show-modal', compact('user'));
    }

    /**
     * 顯示編輯用戶表單（彈跳視窗）
     */
    public function editModal(int $id): View
    {
        $query = new GetUserQuery(new \Modules\Shared\Domain\ValueObjects\UserId($id));
        $user = $this->queryBus->handle($query);

        // 使用 CQRS 查詢獲取角色列表
        $rolesQuery = new \Modules\UserManagement\Application\Queries\ListRolesQuery();
        $roles = $this->queryBus->handle($rolesQuery);

        return view('usermanagement::users.edit-modal', compact('user', 'roles'));
    }

    /**
     * 更新指定用戶
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'avatar' => 'nullable|string'
        ]);

        try {
            $data = $request->all();
            $data['user_id'] = $id;

            $command = UpdateUserCommand::fromArray($data);
            $user = $this->commandBus->dispatch($command);

            $this->notificationService->success('用戶更新成功');
            return redirect()->route('usermanagement.users.index');
        } catch (\Exception $e) {
            $this->notificationService->error('用戶更新失敗: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * 更新指定用戶（彈跳視窗）
     */
    public function updateModal(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'avatar' => 'nullable|string'
        ]);

        try {
            $data = $request->all();
            $data['user_id'] = $id;

            $command = UpdateUserCommand::fromArray($data);
            $user = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'data' => $user,
                'message' => '用戶更新成功'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '用戶更新失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * 批量更新用戶狀態
     */
    public function batchUpdateStatus(Request $request): JsonResponse
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'integer|exists:users,id',
            'status' => 'required|in:active,inactive,pending,suspended'
        ]);

        try {
            $userIds = $request->input('user_ids');
            $status = \Modules\Shared\Domain\Enums\UserStatus::from($request->input('status'));

            $command = new BatchUpdateUserStatusCommand($userIds, $status);
            $result = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => "成功更新 {$result['updated_count']} 個用戶的狀態",
                'updated_count' => $result['updated_count'],
                'failed_count' => $result['failed_count']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '批量更新失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * 批量分配角色
     */
    public function batchAssignRole(Request $request): JsonResponse
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'integer|exists:users,id',
            'role_id' => 'required|integer|exists:roles,id'
        ]);

        try {
            $userIds = $request->input('user_ids');
            $roleId = new \Modules\UserManagement\Domain\ValueObjects\RoleId($request->input('role_id'));

            $command = new BatchAssignRoleCommand($userIds, $roleId);
            $result = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => "成功為 {$result['updated_count']} 個用戶分配角色",
                'updated_count' => $result['updated_count'],
                'failed_count' => $result['failed_count']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '批量分配角色失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * 批量刪除用戶
     */
    public function batchDelete(Request $request): JsonResponse
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'integer|exists:users,id'
        ]);

        try {
            $userIds = $request->input('user_ids');

            $command = new BatchDeleteUsersCommand($userIds);
            $result = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => "成功刪除 {$result['deleted_count']} 個用戶",
                'deleted_count' => $result['deleted_count'],
                'failed_count' => $result['failed_count']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '批量刪除失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * 導出用戶數據為 CSV
     */
    public function exportExcel(Request $request)
    {
        try {
            $query = ListUsersQuery::fromArray($request->all());
            $users = $this->queryBus->handle($query);

            $export = new \Modules\UserManagement\Application\Exports\UsersExport($users);
            $export->exportToCsv();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '導出失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * 導出用戶數據為 PDF
     */
    public function exportPdf(Request $request)
    {
        try {
            $query = ListUsersQuery::fromArray($request->all());
            $users = $this->queryBus->handle($query);

            // 獲取統計數據
            $stats = [
                'total_users' => \Modules\UserManagement\Infrastructure\Models\User::count(),
                'active_users' => \Modules\UserManagement\Infrastructure\Models\User::where('status', 'active')->count(),
                'total_roles' => \Spatie\Permission\Models\Role::count(),
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('usermanagement::exports.users-pdf', [
                'users' => $users,
                'stats' => $stats
            ]);

            $filename = 'users_' . now()->format('Y-m-d_H-i-s') . '.pdf';

            return $pdf->download($filename);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '導出失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * 導出用戶數據為 CSV
     */
    public function exportCsv(Request $request)
    {
        try {
            $query = ListUsersQuery::fromArray($request->all());
            $users = $this->queryBus->handle($query);

            $filename = 'users_' . now()->format('Y-m-d_H-i-s') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($users) {
                $file = fopen('php://output', 'w');

                // 添加 BOM 以支持中文
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                // 標題行
                fputcsv($file, [
                    '用戶ID', '姓名', 'Email', '電話', '角色', '狀態',
                    'Email驗證', '最後登入', '創建時間', '更新時間'
                ]);

                // 數據行
                foreach ($users as $user) {
                    fputcsv($file, [
                        $user->id,
                        $user->name,
                        $user->email,
                        $user->phone ?? '無',
                        $user->roles->first()->display_name ?? '無角色',
                        $this->getStatusText($user->status),
                        $user->email_verified_at ? '已驗證' : '未驗證',
                        $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : '從未登入',
                        $user->created_at->format('Y-m-d H:i:s'),
                        $user->updated_at->format('Y-m-d H:i:s')
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '導出失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * 獲取狀態文字
     */
    private function getStatusText($status): string
    {
        return match($status) {
            'active' => '啟用',
            'inactive' => '停用',
            'pending' => '待審核',
            'suspended' => '暫停',
            'deleted' => '已刪除',
            default => '未知'
        };
    }

    /**
     * 刪除指定用戶
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $command = new DeleteUserCommand(
                new \Modules\Shared\Domain\ValueObjects\UserId($id),
                false // 軟刪除
            );
            $this->commandBus->dispatch($command);

            $this->notificationService->success('用戶刪除成功');
            return redirect()->route('usermanagement.users.index');
        } catch (\Exception $e) {
            $this->notificationService->error('用戶刪除失敗: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * API: 獲取用戶列表
     */
    public function apiIndex(Request $request): JsonResponse
    {
        $query = ListUsersQuery::fromArray($request->all());
        $users = $this->queryBus->handle($query);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * API: 獲取單一用戶
     */
    public function apiShow(int $id): JsonResponse
    {
        $query = new GetUserQuery(new \Modules\Shared\Domain\ValueObjects\UserId($id));
        $user = $this->queryBus->handle($query);

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * API: 創建用戶
     */
    public function apiStore(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'role_id' => 'required|integer|exists:roles,id',
            'avatar' => 'nullable|string'
        ]);

        try {
            $command = CreateUserCommand::fromArray($request->all());
            $user = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'data' => $user,
                'message' => '用戶創建成功'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '用戶創建失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * API: 更新用戶
     */
    public function apiUpdate(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'avatar' => 'nullable|string'
        ]);

        try {
            $data = $request->all();
            $data['user_id'] = $id;

            $command = UpdateUserCommand::fromArray($data);
            $user = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'data' => $user,
                'message' => '用戶更新成功'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '用戶更新失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * API: 刪除用戶
     */
    public function apiDestroy(int $id): JsonResponse
    {
        try {
            $command = new DeleteUserCommand(
                new \Modules\Shared\Domain\ValueObjects\UserId($id),
                false // 軟刪除
            );
            $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '用戶刪除成功'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '用戶刪除失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * 搜尋用戶
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = new SearchUsersQuery(
                searchTerm: $request->input('search'),
                status: $request->input('status'),
                role: $request->input('role'),
                dateFilter: $request->input('date_filter'),
                emailVerified: $request->input('email_verified'),
                sortBy: $request->input('sort_by', 'created_at'),
                sortOrder: $request->input('sort_order', 'desc'),
                perPage: $request->input('per_page', 15)
            );

            $users = $this->queryBus->handle($query);

            return response()->json([
                'success' => true,
                'data' => $users,
                'total' => count($users)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '搜尋失敗: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * 獲取用戶統計
     */
    public function stats(): JsonResponse
    {
        try {
            $query = new GetUserStatsQuery();
            $stats = $this->queryBus->handle($query);

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '獲取統計失敗: ' . $e->getMessage()
            ], 400);
        }
    }
}
