<?php

namespace Modules\CampusManagement\Application\CommandHandlers;

use Modules\CampusManagement\Application\Commands\DeactivateCampusCommand;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\CampusManagement\Domain\Events\CampusUpdated;
use Modules\Shared\Infrastructure\Bus\EventBus;

/**
 * 停用校區命令處理器
 */
class DeactivateCampusCommandHandler
{
    public function __construct(
        private readonly CampusRepositoryInterface $campusRepository,
        private readonly EventBus $eventBus
    ) {}

    public function handle(DeactivateCampusCommand $command): void
    {
        $campus = $this->campusRepository->findById($command->campusId);

        if (!$campus) {
            throw new \Modules\CampusManagement\Domain\Exceptions\CampusNotFoundException('校區不存在');
        }

        $campus->deactivate();
        $this->campusRepository->save($campus);

        $this->eventBus->dispatch(new CampusUpdated($campus));
    }
}
