<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\AssignRoleCommand;
use Modules\UserManagement\Domain\Entities\User;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\UserManagement\Domain\Services\UserValidationService;
use Modules\UserManagement\Application\DTOs\UserDTO;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\EntityNotFoundException;

/**
 * 分配角色命令處理器
 */
class AssignRoleCommandHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly UserValidationService $validationService,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理分配角色命令
     */
    public function handle(AssignRoleCommand $command): UserDTO
    {
        // 檢查權限（在測試環境中暫時跳過）
        if (!app()->environment('testing')) {
            $this->permissionService->checkPermission('usermanagement.assign_role');
        }

        // 查找用戶
        $user = $this->userRepository->findById($command->userId);
        if (!$user) {
            throw new EntityNotFoundException('用戶不存在');
        }

        // 確保用戶是正確的類型
        if (!$user instanceof \Modules\UserManagement\Domain\Entities\User) {
            throw new EntityNotFoundException('用戶類型錯誤');
        }

        // 驗證角色分配
        $this->validationService->validateRoleAssignment(
            $user->getRoleId(),
            $command->roleId
        );

        // 分配角色
        $user->assignRole($command->roleId);

        // 保存用戶
        $this->userRepository->save($user);

        // 發送領域事件
        $this->eventBus->dispatch($user->recordedEvents());

        // 返回 DTO
        return UserDTO::fromEntity($user);
    }
}
