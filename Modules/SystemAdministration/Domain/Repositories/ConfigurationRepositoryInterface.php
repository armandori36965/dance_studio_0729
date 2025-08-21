<?php

namespace Modules\SystemAdministration\Domain\Repositories;

use Modules\SystemAdministration\Domain\Entities\Configuration;

/**
 * 配置儲存庫介面
 * 定義配置資料存取的操作
 */
interface ConfigurationRepositoryInterface
{
    /**
     * 儲存配置
     */
    public function save(Configuration $configuration): void;

    /**
     * 根據鍵查找配置
     */
    public function findByKey(string $key): ?Configuration;

    /**
     * 查找所有配置
     */
    public function findAll(): array;

    /**
     * 根據類型查找配置
     */
    public function findByType(string $type): array;

    /**
     * 更新配置值
     */
    public function updateValue(string $key, string $value): void;

    /**
     * 刪除配置
     */
    public function delete(string $key): void;

    /**
     * 檢查配置是否存在
     */
    public function exists(string $key): bool;
}


