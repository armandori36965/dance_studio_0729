<?php

namespace Modules\CampusManagement\Domain\Repositories;

use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;

/**
 * 校區儲存庫介面
 * 定義校區資料存取契約
 */
interface CampusRepositoryInterface
{
    /**
     * 根據ID查找校區
     */
    public function findById(CampusId $id): ?Campus;

    /**
     * 根據名稱查找校區
     */
    public function findByName(CampusName $name): ?Campus;

    /**
     * 查找所有活躍校區
     */
    public function findAllActive(): array;

    /**
     * 查找所有校區（包含已刪除）
     */
    public function findAll(): array;

    /**
     * 保存校區
     */
    public function save(Campus $campus): void;

    /**
     * 刪除校區
     */
    public function delete(CampusId $id): void;

    /**
     * 檢查校區名稱是否已存在
     */
    public function existsByName(CampusName $name, ?CampusId $excludeId = null): bool;
}
