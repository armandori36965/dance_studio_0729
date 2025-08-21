<?php

namespace Modules\SystemAdministration\Application\QueryHandlers;

use Modules\SystemAdministration\Application\Queries\GetConfigQuery;
use Modules\SystemAdministration\Application\DTOs\ConfigDTO;
use Modules\SystemAdministration\Domain\Repositories\ConfigurationRepositoryInterface;

/**
 * 獲取配置查詢處理器
 */
class GetConfigQueryHandler
{
    public function __construct(
        private readonly ConfigurationRepositoryInterface $configRepository
    ) {}

    /**
     * 處理獲取配置查詢
     */
    public function handle(GetConfigQuery $query): ?ConfigDTO
    {
        $config = $this->configRepository->findByKey($query->key);

        if (!$config) {
            return null;
        }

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


