<?php

namespace Modules\Shared\Domain\Enums;

/**
 * 課程狀態枚舉
 */
enum CourseStatus: string
{
    case DRAFT = 'draft';
    case SCHEDULED = 'scheduled';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case ARCHIVED = 'archived';
    
    /**
     * 獲取顯示名稱
     */
    public function getDisplayName(): string
    {
        return match($this) {
            self::DRAFT => '草稿',
            self::SCHEDULED => '已排課',
            self::IN_PROGRESS => '進行中',
            self::COMPLETED => '已完成',
            self::CANCELLED => '已取消',
            self::ARCHIVED => '已封存',
        };
    }
    
    /**
     * 檢查是否可以編輯
     */
    public function canEdit(): bool
    {
        return in_array($this, [self::DRAFT, self::SCHEDULED]);
    }
    
    /**
     * 檢查是否可以取消
     */
    public function canCancel(): bool
    {
        return in_array($this, [self::SCHEDULED, self::IN_PROGRESS]);
    }
}
