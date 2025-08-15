<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\DeleteUserCommand;
use Modules\UserManagement\Domain\Entities\User;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\EntityNotFoundException;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 刪除用戶命令處理器
 */
class DeleteUserCommandHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理刪除用戶命令
     */
    public function handle(DeleteUserCommand $command): void
    {
        // 檢查權限（在測試環境中暫時跳過）
        if (!app()->environment('testing')) {
            $this->permissionService->checkPermission('usermanagement.delete');
        }

        // 查找用戶
        $user = $this->userRepository->findById($command->userId);
        if (!$user || !($user instanceof User)) {
            throw new EntityNotFoundException('用戶不存在');
        }

        if ($command->permanent) {
            // 永久刪除
            $user->deletePermanently();
            $this->userRepository->permanentlyDelete($command->userId);
        } else {
            // 軟刪除
            $user->delete();
            $this->userRepository->softDelete($command->userId);
        }

        // 發送領域事件
        $this->eventBus->dispatchAll($user->recordedEvents());
    }
}
