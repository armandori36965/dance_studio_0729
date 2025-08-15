<?php

namespace Modules\Shared\Domain\Enums;

/**
 * 報名狀態枚舉
 */
enum EnrollmentStatus: string
{
    case ACTIVE = 'active';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';

    /**
     * 獲取顯示名稱
     */
    public function getDisplayName(): string
    {
        return match($this) {
            self::ACTIVE => '活躍',
            self::CANCELLED => '已取消',
            self::COMPLETED => '已完成',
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
     * 檢查是否可以取消
     */
    public function canBeCancelled(): bool
    {
        return $this === self::ACTIVE;
    }
}
