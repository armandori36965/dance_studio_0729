<?php

namespace Modules\Reporting\Domain\Entities;

use Modules\Reporting\Domain\ValueObjects\ReportId;
use Modules\Shared\Domain\ValueObjects\UserId;
use DateTime;

/**
 * 報表實體
 * 代表系統中的一個報表
 */
class Report
{
    private ReportId $id;
    private string $name;
    private string $type;
    private array $parameters;
    private string $status;
    private ?string $filePath;
    private UserId $generatedBy;
    private DateTime $generatedAt;
    private ?DateTime $completedAt;

    public function __construct(
        ReportId $id,
        string $name,
        string $type,
        array $parameters,
        UserId $generatedBy
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->parameters = $parameters;
        $this->status = 'pending';
        $this->filePath = null;
        $this->generatedBy = $generatedBy;
        $this->generatedAt = new DateTime();
        $this->completedAt = null;
    }

    /**
     * 獲取報表 ID
     */
    public function getId(): ReportId
    {
        return $this->id;
    }

    /**
     * 獲取報表名稱
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * 獲取報表類型
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * 獲取報表參數
     */
    public function getParameters(): array
    {
        return $this->parameters;
    }

    /**
     * 獲取報表狀態
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * 獲取檔案路徑
     */
    public function getFilePath(): ?string
    {
        return $this->filePath;
    }

    /**
     * 獲取生成者 ID
     */
    public function getGeneratedBy(): UserId
    {
        return $this->generatedBy;
    }

    /**
     * 獲取生成時間
     */
    public function getGeneratedAt(): DateTime
    {
        return $this->generatedAt;
    }

    /**
     * 獲取完成時間
     */
    public function getCompletedAt(): ?DateTime
    {
        return $this->completedAt;
    }

    /**
     * 標記為處理中
     */
    public function markAsProcessing(): void
    {
        $this->status = 'processing';
    }

    /**
     * 標記為完成
     */
    public function markAsCompleted(string $filePath): void
    {
        $this->status = 'completed';
        $this->filePath = $filePath;
        $this->completedAt = new DateTime();
    }

    /**
     * 標記為失敗
     */
    public function markAsFailed(): void
    {
        $this->status = 'failed';
        $this->completedAt = new DateTime();
    }

    /**
     * 檢查是否已完成
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * 檢查是否失敗
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * 檢查是否處理中
     */
    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }
}


