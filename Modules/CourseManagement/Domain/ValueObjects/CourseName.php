<?php

namespace Modules\CourseManagement\Domain\ValueObjects;

use Modules\Shared\Domain\Entities\ValueObject;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 課程名稱值物件
 */
class CourseName extends ValueObject
{
    private string $value;
    
    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = trim($value);
    }
    
    /**
     * 驗證課程名稱
     */
    private function validate(string $value): void
    {
        $trimmedValue = trim($value);
        
        if (empty($trimmedValue)) {
            throw new InvalidOperationException('課程名稱不能為空');
        }
        
        if (strlen($trimmedValue) > 255) {
            throw new InvalidOperationException('課程名稱不能超過255個字符');
        }
        
        if (strlen($trimmedValue) < 2) {
            throw new InvalidOperationException('課程名稱至少需要2個字符');
        }
        
        // 檢查是否包含特殊字符
        if (preg_match('/[<>"\']/', $trimmedValue)) {
            throw new InvalidOperationException('課程名稱不能包含特殊字符');
        }
    }
    
    /**
     * 獲取值
     */
    public function value(): string
    {
        return $this->value;
    }
    
    /**
     * 獲取課程名稱的簡短版本（用於顯示）
     */
    public function getShortName(int $length = 50): string
    {
        if (strlen($this->value) <= $length) {
            return $this->value;
        }
        
        return substr($this->value, 0, $length) . '...';
    }
    
    /**
     * 檢查是否包含關鍵字
     */
    public function containsKeyword(string $keyword): bool
    {
        return stripos($this->value, $keyword) !== false;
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
