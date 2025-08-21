<?php

namespace Modules\SystemAdministration\Domain\Repositories;

use Modules\SystemAdministration\Domain\Entities\Backup;

/**
 * 備份儲存庫介面
 * 定義備份資料存取的操作
 */
interface BackupRepositoryInterface
{
    /**
     * 儲存備份
     */
    public function save(Backup $backup): void;

    /**
     * 根據 ID 查找備份
     */
    public function findById(string $id): ?Backup;

    /**
     * 查找所有備份
     */
    public function findAll(): array;

    /**
     * 根據類型查找備份
     */
    public function findByType(string $type): array;

    /**
     * 根據狀態查找備份
     */
    public function findByStatus(string $status): array;

    /**
     * 更新備份狀態
     */
    public function updateStatus(string $id, string $status, ?string $filePath = null, ?int $fileSize = null): void;

    /**
     * 刪除備份
     */
    public function delete(string $id): void;

    /**
     * 獲取最近的備份
     */
    public function getLatestBackup(string $type = null): ?Backup;
}


