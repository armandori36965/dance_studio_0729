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
     * 獲取顯示名稱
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
     * 檢查是否為活躍狀態
     */
    public function isActive(): bool
    {
        return $this === self::ACTIVE;
    }
    
    /**
     * 檢查是否可以登入
     */
    public function canLogin(): bool
    {
        return in_array($this, [self::ACTIVE, self::PENDING]);
    }
}
