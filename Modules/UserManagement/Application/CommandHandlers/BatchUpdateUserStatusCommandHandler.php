<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\BatchUpdateUserStatusCommand;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\Shared\Application\EventBus;
use Modules\UserManagement\Application\DTOs\UserDTO;

class BatchUpdateUserStatusCommandHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly EventBus $eventBus
    ) {}

    public function handle(BatchUpdateUserStatusCommand $command): array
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

                // 根據狀態調用相應的方法
                if ($command->status === \Modules\Shared\Domain\Enums\UserStatus::ACTIVE) {
                    $user->activate();
                } elseif ($command->status === \Modules\Shared\Domain\Enums\UserStatus::INACTIVE) {
                    $user->deactivate();
                }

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
