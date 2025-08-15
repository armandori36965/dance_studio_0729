<?php

namespace Modules\CampusManagement\Application\CommandHandlers;

use Modules\CampusManagement\Application\Commands\DeleteCampusCommand;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 刪除校區命令處理器
 */
class DeleteCampusCommandHandler
{
    public function __construct(
        private readonly CampusRepositoryInterface $campusRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(DeleteCampusCommand $command): void
    {
        // 檢查權限
        $this->permissionService->checkPermission('campusmanagement.delete');

        // 查找校區
        $campus = $this->campusRepository->findById($command->campusId);
        if (!$campus) {
            throw new \InvalidArgumentException('校區不存在');
        }

        // 刪除校區
        $campus->delete();

        // 保存校區
        $this->campusRepository->save($campus);

        // 分派事件
        $this->eventBus->dispatchAll($campus->recordedEvents());
    }
}
