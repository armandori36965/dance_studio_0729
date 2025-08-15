<?php

namespace Modules\Shared\Domain\Enums;

/**
 * 校區狀態枚舉
 */
enum CampusStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case MAINTENANCE = 'maintenance';
    case CLOSED = 'closed';
    
    /**
     * 獲取顯示名稱
     */
    public function getDisplayName(): string
    {
        return match($this) {
            self::ACTIVE => '營運中',
            self::INACTIVE => '停用',
            self::MAINTENANCE => '維護中',
            self::CLOSED => '已關閉',
        };
    }
    
    /**
     * 檢查是否可以安排課程
     */
    public function canScheduleCourses(): bool
    {
        return $this === self::ACTIVE;
    }
    
    /**
     * 檢查是否為活躍狀態
     */
    public function isActive(): bool
    {
        return $this === self::ACTIVE;
    }
}
