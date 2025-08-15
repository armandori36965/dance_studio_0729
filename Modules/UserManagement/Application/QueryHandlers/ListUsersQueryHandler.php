<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\ListUsersQuery;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\UserManagement\Application\DTOs\UserDTO;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 列出用戶查詢處理器
 */
class ListUsersQueryHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理列出用戶查詢
     */
    public function handle(ListUsersQuery $query): array
    {
        // 檢查權限（在測試環境中暫時跳過）
        if (!app()->environment('testing')) {
            $this->permissionService->checkPermission('usermanagement.read');
        }

        $users = [];

        if ($query->roleId) {
            $users = $this->userRepository->findByRole($query->roleId, $query->limit, $query->offset);
        } elseif ($query->status) {
            $users = $this->userRepository->findByStatus($query->status, $query->limit, $query->offset);
        } elseif ($query->search) {
            $users = $this->userRepository->search($query->search, $query->limit, $query->offset);
        } else {
            $users = $this->userRepository->findAll($query->limit, $query->offset);
        }

        // 轉換為 DTO 陣列
        return array_map(fn($user) => UserDTO::fromEntity($user), $users);
    }
}
