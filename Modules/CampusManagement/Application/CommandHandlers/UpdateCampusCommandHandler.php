<?php

namespace Modules\CampusManagement\Application\CommandHandlers;

use Modules\CampusManagement\Application\Commands\UpdateCampusCommand;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\CampusManagement\Application\DTOs\CampusDTO;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 更新校區命令處理器
 */
class UpdateCampusCommandHandler
{
    public function __construct(
        private readonly CampusRepositoryInterface $campusRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(UpdateCampusCommand $command): CampusDTO
    {
        // 檢查權限
        $this->permissionService->checkPermission('campusmanagement.update');

        // 查找校區
        $campus = $this->campusRepository->findById($command->campusId);
        if (!$campus) {
            throw new \InvalidArgumentException('校區不存在');
        }

        // 檢查校區名稱是否已存在（排除當前校區）
        if ($this->campusRepository->existsByName($command->name, $command->campusId)) {
            throw new \InvalidArgumentException('校區名稱已存在');
        }

        // 更新校區
        $campus->update(
            $command->name,
            $command->address,
            $command->phone,
            $command->email,
            $command->description
        );

        // 保存校區
        $this->campusRepository->save($campus);

        // 分派事件
        $this->eventBus->dispatchAll($campus->recordedEvents());

        return CampusDTO::fromEntity($campus);
    }
}
