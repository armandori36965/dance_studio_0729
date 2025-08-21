<?php

namespace Modules\SystemAdministration\Application\CommandHandlers;

use Modules\SystemAdministration\Application\Commands\UpdateConfigCommand;
use Modules\SystemAdministration\Application\DTOs\ConfigDTO;
use Modules\SystemAdministration\Domain\Repositories\ConfigurationRepositoryInterface;
use Modules\Shared\Application\EventBus;
use Illuminate\Support\Facades\Log;

/**
 * 更新配置命令處理器
 */
class UpdateConfigCommandHandler
{
    public function __construct(
        private readonly ConfigurationRepositoryInterface $configRepository,
        private readonly EventBus $eventBus
    ) {}

    /**
     * 處理更新配置命令
     */
    public function handle(UpdateConfigCommand $command): ConfigDTO
    {
        // 查找現有配置
        $config = $this->configRepository->findByKey($command->key);

        if ($config) {
            // 更新現有配置
            $config->updateValue($command->value, $command->updatedBy);
        } else {
            // 創建新配置（這裡需要創建 Configuration 實體）
            // 由於沒有完整的實體創建邏輯，這裡先記錄錯誤
            Log::error('配置不存在，無法更新', [
                'key' => $command->key,
                'updated_by' => $command->updatedBy->value()
            ]);
            throw new \Exception('配置不存在: ' . $command->key);
        }

        // 儲存配置
        $this->configRepository->save($config);

        // 記錄日誌
        Log::info('配置已更新', [
            'key' => $command->key,
            'updated_by' => $command->updatedBy->value()
        ]);

        // 返回 DTO
        return new ConfigDTO(
            key: $config->getKey(),
            value: $config->getValue(),
            type: $config->getType(),
            description: $config->getDescription(),
            isEncrypted: $config->isEncrypted(),
            updatedBy: $config->getUpdatedBy()->value(),
            updatedAt: $config->getUpdatedAt()
        );
    }
}


