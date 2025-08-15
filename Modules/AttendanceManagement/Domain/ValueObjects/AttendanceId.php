<?php

namespace Modules\AttendanceManagement\Domain\ValueObjects;

use Modules\Shared\Domain\Entities\ValueObject;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 出勤ID值物件
 */
class AttendanceId extends ValueObject
{
    private int $value;
    
    public function __construct(int $value)
    {
        if ($value <= 0) {
            throw new InvalidOperationException('出勤 ID 必須大於 0');
        }
        
        $this->value = $value;
    }
    
    /**
     * 獲取值
     */
    public function value(): int
    {
        return $this->value;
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
        return (string) $this->value;
    }
    
    /**
     * 獲取值物件的陣列表示
     */
    public function toArray(): array
    {
        return ['value' => $this->value];
    }
}
