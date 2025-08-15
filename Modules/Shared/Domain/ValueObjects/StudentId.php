<?php

namespace Modules\Shared\Domain\ValueObjects;

use InvalidArgumentException;
use Illuminate\Support\Str;

/**
 * 學生 ID 值物件
 * 封裝學生識別碼的業務邏輯
 */
class StudentId
{
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * 從字串創建 StudentId
     */
    public static function fromString(string $value): self
    {
        if (empty($value)) {
            throw new InvalidArgumentException('學生 ID 不能為空');
        }

        if (!is_string($value)) {
            throw new InvalidArgumentException('學生 ID 必須是字串');
        }

        return new self($value);
    }

    /**
     * 生成新的 StudentId
     */
    public static function generate(): self
    {
        return new self((string) Str::uuid());
    }

    /**
     * 取得值
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * 轉換為字串
     */
    public function toString(): string
    {
        return $this->value;
    }

    /**
     * 比較是否相等
     */
    public function equals(StudentId $other): bool
    {
        return $this->value === $other->value;
    }

    /**
     * 轉換為字串（魔術方法）
     */
    public function __toString(): string
    {
        return $this->value;
    }
}
