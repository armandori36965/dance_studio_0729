<?php

namespace Modules\CampusManagement\Application\CommandHandlers;

use Modules\CampusManagement\Application\Commands\CreateCampusCommand;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\CampusManagement\Application\DTOs\CampusDTO;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 創建校區命令處理器
 */
class CreateCampusCommandHandler
{
    public function __construct(
        private readonly CampusRepositoryInterface $campusRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(CreateCampusCommand $command): CampusDTO
    {
        // 檢查權限
        $this->permissionService->checkPermission('campusmanagement.create');

        // 檢查校區名稱是否已存在
        if ($this->campusRepository->existsByName($command->name)) {
            throw new \InvalidArgumentException('校區名稱已存在');
        }

        // 創建校區
        $campus = Campus::create(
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
