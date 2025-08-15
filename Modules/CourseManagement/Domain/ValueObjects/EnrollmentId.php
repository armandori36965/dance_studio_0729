<?php

namespace Modules\CourseManagement\Domain\ValueObjects;

use Modules\Shared\Domain\Entities\ValueObject;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;
use Ramsey\Uuid\Uuid;

/**
 * 報名ID值物件
 */
class EnrollmentId extends ValueObject
{
    private string $value;
    
    public function __construct(string $value)
    {
        if (!Uuid::isValid($value)) {
            throw new InvalidOperationException('無效的報名ID格式');
        }
        
        $this->value = $value;
    }
    
    /**
     * 生成新的報名ID
     */
    public static function generate(): self
    {
        return new self(Uuid::uuid4()->toString());
    }
    
    /**
     * 從字串創建報名ID
     */
    public static function fromString(string $value): self
    {
        return new self($value);
    }
    
    /**
     * 獲取值
     */
    public function value(): string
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
        return $this->value;
    }
    
    /**
     * 獲取值物件的陣列表示
     */
    public function toArray(): array
    {
        return ['value' => $this->value];
    }
}
