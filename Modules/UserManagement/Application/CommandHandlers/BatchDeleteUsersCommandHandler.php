<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\BatchDeleteUsersCommand;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\Shared\Application\EventBus;

class BatchDeleteUsersCommandHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly EventBus $eventBus
    ) {}

    public function handle(BatchDeleteUsersCommand $command): array
    {
        $deletedUsers = [];
        $failedUsers = [];

        foreach ($command->userIds as $userId) {
            try {
                $user = $this->userRepository->findById($userId);

                if (!$user) {
                    $failedUsers[] = $userId;
                    continue;
                }

                // 軟刪除用戶
                $user->delete();

                // 使用 saveMany 方法批量保存
                $this->userRepository->saveMany([$user]);

                $this->eventBus->dispatchAll($user->recordedEvents());

                $deletedUsers[] = $userId;
            } catch (\Exception $e) {
                $failedUsers[] = $userId;
            }
        }

        return [
            'success' => true,
            'deleted_count' => count($deletedUsers),
            'failed_count' => count($failedUsers),
            'deleted_users' => $deletedUsers,
            'failed_users' => $failedUsers
        ];
    }
}
