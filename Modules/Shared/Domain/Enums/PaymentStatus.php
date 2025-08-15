<?php

namespace Modules\Shared\Domain\Enums;

/**
 * 付款狀態枚舉
 */
enum PaymentStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case CANCELLED = 'cancelled';
    case REFUNDED = 'refunded';
    
    /**
     * 獲取顯示名稱
     */
    public function getDisplayName(): string
    {
        return match($this) {
            self::PENDING => '待處理',
            self::PROCESSING => '處理中',
            self::COMPLETED => '已完成',
            self::FAILED => '失敗',
            self::CANCELLED => '已取消',
            self::REFUNDED => '已退款',
        };
    }
    
    /**
     * 檢查是否為最終狀態
     */
    public function isFinal(): bool
    {
        return in_array($this, [self::COMPLETED, self::FAILED, self::CANCELLED, self::REFUNDED]);
    }
    
    /**
     * 檢查是否可以退款
     */
    public function canRefund(): bool
    {
        return $this === self::COMPLETED;
    }
}
