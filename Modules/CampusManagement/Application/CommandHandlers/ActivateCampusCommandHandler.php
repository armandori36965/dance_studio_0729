<?php

namespace Modules\CampusManagement\Application\CommandHandlers;

use Modules\CampusManagement\Application\Commands\ActivateCampusCommand;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\CampusManagement\Domain\Events\CampusUpdated;
use Modules\Shared\Infrastructure\Bus\EventBus;

/**
 * 啟用校區命令處理器
 */
class ActivateCampusCommandHandler
{
    public function __construct(
        private readonly CampusRepositoryInterface $campusRepository,
        private readonly EventBus $eventBus
    ) {}

    public function handle(ActivateCampusCommand $command): void
    {
        $campus = $this->campusRepository->findById($command->campusId);

        if (!$campus) {
            throw new \Modules\CampusManagement\Domain\Exceptions\CampusNotFoundException('校區不存在');
        }

        $campus->activate();
        $this->campusRepository->save($campus);

        $this->eventBus->dispatch(new CampusUpdated($campus));
    }
}
