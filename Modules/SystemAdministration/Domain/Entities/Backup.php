<?php

namespace Modules\SystemAdministration\Domain\Entities;

use Modules\Shared\Domain\ValueObjects\UserId;
use DateTime;

/**
 * 系統備份實體
 * 代表系統中的一個備份記錄
 */
class Backup
{
    private string $id;
    private string $name;
    private string $type;
    private string $filePath;
    private int $fileSize;
    private string $status;
    private UserId $createdBy;
    private DateTime $createdAt;
    private ?DateTime $completedAt;

    public function __construct(
        string $id,
        string $name,
        string $type,
        UserId $createdBy
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->filePath = '';
        $this->fileSize = 0;
        $this->status = 'pending';
        $this->createdBy = $createdBy;
        $this->createdAt = new DateTime();
        $this->completedAt = null;
    }

    /**
     * 獲取備份 ID
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * 獲取備份名稱
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * 獲取備份類型
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * 獲取檔案路徑
     */
    public function getFilePath(): string
    {
        return $this->filePath;
    }

    /**
     * 獲取檔案大小
     */
    public function getFileSize(): int
    {
        return $this->fileSize;
    }

    /**
     * 獲取備份狀態
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * 獲取創建者 ID
     */
    public function getCreatedBy(): UserId
    {
        return $this->createdBy;
    }

    /**
     * 獲取創建時間
     */
    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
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
    public function markAsCompleted(string $filePath, int $fileSize): void
    {
        $this->status = 'completed';
        $this->filePath = $filePath;
        $this->fileSize = $fileSize;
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

    /**
     * 檢查是否待處理
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}


