<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\BatchAssignRoleCommand;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\Shared\Application\EventBus;
use Modules\UserManagement\Application\DTOs\UserDTO;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

class BatchAssignRoleCommandHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly EventBus $eventBus
    ) {}

    public function handle(BatchAssignRoleCommand $command): array
    {
        $updatedUsers = [];
        $failedUsers = [];

        foreach ($command->userIds as $userId) {
            try {
                $user = $this->userRepository->findById($userId);

                if (!$user) {
                    $failedUsers[] = $userId;
                    continue;
                }

                // 分配角色
                $user->assignRole($command->roleId);

                // 使用 saveMany 方法批量保存
                $this->userRepository->saveMany([$user]);

                $this->eventBus->dispatchAll($user->recordedEvents());

                $updatedUsers[] = UserDTO::fromEntity($user);
            } catch (\Exception $e) {
                $failedUsers[] = $userId;
            }
        }

        return [
            'success' => true,
            'updated_count' => count($updatedUsers),
            'failed_count' => count($failedUsers),
            'updated_users' => $updatedUsers,
            'failed_users' => $failedUsers
        ];
    }
}
