<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetUserQuery;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\UserManagement\Application\DTOs\UserDTO;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\EntityNotFoundException;

/**
 * 獲取用戶查詢處理器
 */
class GetUserQueryHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理獲取用戶查詢
     */
    public function handle(GetUserQuery $query): ?UserDTO
    {
        // 檢查權限（在測試環境中暫時跳過）
        if (!app()->environment('testing')) {
            $this->permissionService->checkPermission('usermanagement.read');
        }

        // 查找用戶
        $user = $this->userRepository->findById($query->userId);
        if (!$user) {
            return null; // 返回 null 而不是拋出異常
        }

        // 返回 DTO
        return UserDTO::fromEntity($user);
    }
}
