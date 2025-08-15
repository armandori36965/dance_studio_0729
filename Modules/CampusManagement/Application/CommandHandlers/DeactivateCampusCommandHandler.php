<?php

namespace Modules\CampusManagement\Application\CommandHandlers;

use Modules\CampusManagement\Application\Commands\DeactivateCampusCommand;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\CampusManagement\Application\DTOs\CampusDTO;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 停用校區命令處理器
 */
class DeactivateCampusCommandHandler
{
    public function __construct(
        private readonly CampusRepositoryInterface $campusRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(DeactivateCampusCommand $command): CampusDTO
    {
        // 檢查權限
        $this->permissionService->checkPermission('campusmanagement.update');

        // 查找校區
        $campus = $this->campusRepository->findById($command->campusId);
        if (!$campus) {
            throw new \InvalidArgumentException('校區不存在');
        }

        // 停用校區
        $campus->deactivate();

        // 保存校區
        $this->campusRepository->save($campus);

        // 分派事件
        $this->eventBus->dispatchAll($campus->recordedEvents());

        return CampusDTO::fromEntity($campus);
    }
}
