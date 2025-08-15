<?php

namespace Modules\AttendanceManagement\Domain\ValueObjects;

use Modules\Shared\Domain\Entities\ValueObject;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 出勤狀態值物件
 */
class AttendanceStatus extends ValueObject
{
    public const PRESENT = 'present';
    public const ABSENT = 'absent';
    public const LATE = 'late';
    public const EXCUSED = 'excused';

    private string $value;
    
    public function __construct(string $value)
    {
        if (!in_array($value, [self::PRESENT, self::ABSENT, self::LATE, self::EXCUSED])) {
            throw new InvalidOperationException('無效的出勤狀態');
        }
        
        $this->value = $value;
    }
    
    /**
     * 獲取值
     */
    public function value(): string
    {
        return $this->value;
    }
    
    /**
     * 檢查是否為出席
     */
    public function isPresent(): bool
    {
        return $this->value === self::PRESENT;
    }
    
    /**
     * 檢查是否為缺席
     */
    public function isAbsent(): bool
    {
        return $this->value === self::ABSENT;
    }
    
    /**
     * 檢查是否為遲到
     */
    public function isLate(): bool
    {
        return $this->value === self::LATE;
    }
    
    /**
     * 檢查是否為請假
     */
    public function isExcused(): bool
    {
        return $this->value === self::EXCUSED;
    }
    
    /**
     * 獲取中文描述
     */
    public function getText(): string
    {
        return match($this->value) {
            self::PRESENT => '出席',
            self::ABSENT => '缺席',
            self::LATE => '遲到',
            self::EXCUSED => '請假',
            default => '未知'
        };
    }
    
    /**
     * 獲取 CSS 類別
     */
    public function getCssClass(): string
    {
        return match($this->value) {
            self::PRESENT => 'badge bg-success',
            self::ABSENT => 'badge bg-danger',
            self::LATE => 'badge bg-warning',
            self::EXCUSED => 'badge bg-info',
            default => 'badge bg-secondary'
        };
    }
    
    /**
     * 比較兩個值物件是否相等
     */
    public function equals(ValueObject $other): bool
    {
        if (!$other instanceof self) {
            return false;
        }
        
        return $this->value === $other->value;
    }
    
    /**
     * 獲取值物件的字串表示
     */
    public function toString(): string
    {
        return $this->value;
    }
    
    /**
     * 獲取值物件的陣列表示
     */
    public function toArray(): array
    {
        return ['value' => $this->value];
    }
    
    /**
     * 獲取所有可用的狀態
     */
    public static function getAllStatuses(): array
    {
        return [
            self::PRESENT,
            self::ABSENT,
            self::LATE,
            self::EXCUSED
        ];
    }
    
    /**
     * 從字串創建狀態值物件
     */
    public static function fromString(string $value): self
    {
        return new self($value);
    }
}
