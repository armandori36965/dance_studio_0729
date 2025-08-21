<?php

namespace Modules\SystemAdministration\Domain\Entities;

use Modules\Shared\Domain\ValueObjects\UserId;
use DateTime;

/**
 * 系統配置實體
 * 代表系統中的一個配置項目
 */
class Configuration
{
    private string $key;
    private string $value;
    private string $type;
    private string $description;
    private bool $isEncrypted;
    private UserId $updatedBy;
    private DateTime $updatedAt;

    public function __construct(
        string $key,
        string $value,
        string $type,
        string $description,
        bool $isEncrypted,
        UserId $updatedBy
    ) {
        $this->key = $key;
        $this->value = $value;
        $this->type = $type;
        $this->description = $description;
        $this->isEncrypted = $isEncrypted;
        $this->updatedBy = $updatedBy;
        $this->updatedAt = new DateTime();
    }

    /**
     * 獲取配置鍵
     */
    public function getKey(): string
    {
        return $this->key;
    }

    /**
     * 獲取配置值
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * 獲取配置類型
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * 獲取配置描述
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * 檢查是否加密
     */
    public function isEncrypted(): bool
    {
        return $this->isEncrypted;
    }

    /**
     * 獲取更新者 ID
     */
    public function getUpdatedBy(): UserId
    {
        return $this->updatedBy;
    }

    /**
     * 獲取更新時間
     */
    public function getUpdatedAt(): DateTime
    {
        return $this->updatedAt;
    }

    /**
     * 更新配置值
     */
    public function updateValue(string $value, UserId $updatedBy): void
    {
        $this->value = $value;
        $this->updatedBy = $updatedBy;
        $this->updatedAt = new DateTime();
    }

    /**
     * 更新配置描述
     */
    public function updateDescription(string $description, UserId $updatedBy): void
    {
        $this->description = $description;
        $this->updatedBy = $updatedBy;
        $this->updatedAt = new DateTime();
    }

    /**
     * 設置加密狀態
     */
    public function setEncrypted(bool $isEncrypted, UserId $updatedBy): void
    {
        $this->isEncrypted = $isEncrypted;
        $this->updatedBy = $updatedBy;
        $this->updatedAt = new DateTime();
    }
}


