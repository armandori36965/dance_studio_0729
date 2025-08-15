<?php

namespace Modules\Shared\Domain\Entities;

/**
 * 儲存庫介面基類
 * 所有儲存庫介面都應該繼承此類
 */
interface Repository
{
    /**
     * 儲存實體
     */
    public function save(Entity $entity): void;

    /**
     * 根據 ID 查找實體
     */
    public function findById($id): ?Entity;

    /**
     * 刪除實體
     */
    public function delete(Entity $entity): void;

    /**
     * 檢查實體是否存在
     */
    public function exists($id): bool;
}
