<?php

namespace Modules\Reporting\Domain\Repositories;

use Modules\Reporting\Domain\Entities\Report;
use Modules\Reporting\Domain\ValueObjects\ReportId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 報表儲存庫介面
 * 定義報表資料存取的操作
 */
interface ReportRepositoryInterface
{
    /**
     * 儲存報表
     */
    public function save(Report $report): void;

    /**
     * 根據 ID 查找報表
     */
    public function findById(ReportId $id): ?Report;

    /**
     * 根據生成者查找報表
     */
    public function findByGeneratedBy(UserId $userId): array;

    /**
     * 根據類型查找報表
     */
    public function findByType(string $type): array;

    /**
     * 根據狀態查找報表
     */
    public function findByStatus(string $status): array;

    /**
     * 查找所有報表
     */
    public function findAll(): array;

    /**
     * 刪除報表
     */
    public function delete(ReportId $id): void;

    /**
     * 更新報表狀態
     */
    public function updateStatus(ReportId $id, string $status, ?string $filePath = null): void;
}


