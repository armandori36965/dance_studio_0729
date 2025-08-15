<?php

namespace Modules\CourseManagement\Domain\ValueObjects;

use Modules\Shared\Domain\Entities\ValueObject;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 課程ID值物件
 */
class CourseId extends ValueObject
{
    private int $value;
    
    public function __construct(int $value)
    {
        if ($value <= 0) {
            throw new InvalidOperationException('課程ID必須大於0');
        }
        
        $this->value = $value;
    }
    
    /**
     * 生成新的課程ID
     */
    public static function generate(): self
    {
        return new self(rand(1, 999999));
    }
    
    /**
     * 從字串創建課程ID
     */
    public static function fromString(string $value): self
    {
        if (!is_numeric($value) || (int)$value <= 0) {
            throw new InvalidOperationException('課程ID格式無效');
        }
        return new self((int)$value);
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
