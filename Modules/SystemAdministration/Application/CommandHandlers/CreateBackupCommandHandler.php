<?php

namespace Modules\SystemAdministration\Application\CommandHandlers;

use Modules\SystemAdministration\Application\Commands\CreateBackupCommand;
use Modules\SystemAdministration\Domain\Entities\Backup;
use Modules\SystemAdministration\Domain\Repositories\BackupRepositoryInterface;
use Modules\Shared\Application\EventBus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * 創建備份命令處理器
 */
class CreateBackupCommandHandler
{
    public function __construct(
        private readonly BackupRepositoryInterface $backupRepository,
        private readonly EventBus $eventBus
    ) {}

    /**
     * 處理創建備份命令
     */
    public function handle(CreateBackupCommand $command): void
    {
        // 創建備份實體
        $backup = new Backup(
            id: Str::uuid()->toString(),
            name: $command->name,
            type: $command->type,
            createdBy: $command->createdBy
        );

        // 儲存備份
        $this->backupRepository->save($backup);

        // 記錄日誌
        Log::info('備份創建命令已處理', [
            'backup_id' => $backup->getId(),
            'name' => $backup->getName(),
            'type' => $backup->getType(),
            'created_by' => $command->createdBy->value()
        ]);

        // 這裡可以觸發備份處理事件
        // $this->eventBus->dispatch(new BackupCreatedEvent($backup));
    }
}


