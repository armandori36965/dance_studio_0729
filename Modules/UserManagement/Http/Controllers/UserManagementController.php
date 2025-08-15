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
use Modules\UserManagement\Application\Queries\GetUserQuery;
use Modules\UserManagement\Application\Queries\ListUsersQuery;
use Modules\Shared\Infrastructure\Bus\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Infrastructure\Bus\EventBus;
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
        $query = ListUsersQuery::fromArray($request->all());
        $userDTOs = $this->queryBus->handle($query);

        // 將 DTO 物件轉換為陣列格式供視圖使用
        $users = array_map(fn($userDTO) => $userDTO->toArray(), $userDTOs);

        return view('usermanagement::users.index', compact('users'));
    }

    /**
     * 顯示創建用戶表單
     */
    public function create(): View
    {
        return view('usermanagement::users.create');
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
     * 顯示指定用戶
     */
    public function show(int $id): View
    {
        $query = new GetUserQuery(new \Modules\Shared\Domain\ValueObjects\UserId($id));
        $user = $this->queryBus->handle($query);

        return view('usermanagement::users.show', compact('user'));
    }

    /**
     * 顯示編輯用戶表單
     */
    public function edit(int $id): View
    {
        $query = new GetUserQuery(new \Modules\Shared\Domain\ValueObjects\UserId($id));
        $user = $this->queryBus->handle($query);

        return view('usermanagement::users.edit', compact('user'));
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
}
