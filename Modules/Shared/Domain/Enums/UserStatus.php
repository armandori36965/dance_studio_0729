<?php

namespace Modules\Shared\Domain\Enums;

/**
 * 使用者狀態枚舉
 */
enum UserStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case SUSPENDED = 'suspended';
    case PENDING = 'pending';
    case DELETED = 'deleted';

    /**
     * 取得顯示名稱
     */
    public function getDisplayName(): string
    {
        return match($this) {
            self::ACTIVE => '啟用',
            self::INACTIVE => '停用',
            self::SUSPENDED => '暫停',
            self::PENDING => '待審核',
            self::DELETED => '已刪除',
        };
    }

    /**
     * 檢查是否為啟用狀態
     */
    public function isActive(): bool
    {
        return $this === self::ACTIVE;
    }

    /**
     * 檢查是否為停用狀態
     */
    public function isInactive(): bool
    {
        return $this === self::INACTIVE;
    }

    /**
     * 檢查是否為暫停狀態
     */
    public function isSuspended(): bool
    {
        return $this === self::SUSPENDED;
    }

    /**
     * 檢查是否為待審核狀態
     */
    public function isPending(): bool
    {
        return $this === self::PENDING;
    }
}
