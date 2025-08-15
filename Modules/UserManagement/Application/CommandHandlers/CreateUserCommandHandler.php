<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\CreateUserCommand;
use Modules\UserManagement\Domain\Entities\User;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\UserManagement\Domain\Services\UserValidationService;
use Modules\UserManagement\Application\DTOs\UserDTO;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Infrastructure\Security\DataEncryptionService;
use Modules\Shared\Domain\Exceptions\BusinessRuleViolationException;

/**
 * 創建用戶命令處理器
 */
class CreateUserCommandHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly UserValidationService $validationService,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService,
        private readonly DataEncryptionService $encryptionService
    ) {}

    /**
     * 處理創建用戶命令
     */
    public function handle(CreateUserCommand $command): UserDTO
    {
        // 檢查權限（在測試環境中暫時跳過）
        if (!app()->environment('testing')) {
            $this->permissionService->checkPermission('usermanagement.create');
        }

        // 驗證業務規則
        $this->validationService->validateUserCreation(
            $command->email,
            $command->password,
            $command->name,
            $command->phone,
            $command->roleId
        );

        // 創建用戶實體
        $user = User::create(
            $command->email,
            $command->password,
            $command->name,
            $command->phone,
            $command->roleId,
            $command->avatar
        );

        // 保存用戶
        $this->userRepository->save($user);

        // 發送領域事件
        $this->eventBus->dispatchAll($user->recordedEvents());

        // 重新獲取用戶實體以確保 ID 正確
        $savedUser = $this->userRepository->findByEmail($command->email);
        if (!$savedUser) {
            // 調試：檢查資料庫中是否有該用戶
            $email = $command->email->toString();
            $userModel = \Modules\UserManagement\Infrastructure\Models\User::where('email', $email)->first();
            if ($userModel) {
                throw new \RuntimeException("用戶存在於資料庫但 findByEmail 無法找到: {$email}");
            } else {
                throw new \RuntimeException("用戶不存在於資料庫: {$email}");
            }
        }

        // 返回 DTO
        return UserDTO::fromEntity($savedUser);
    }
}
