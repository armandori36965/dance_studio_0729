<?php

namespace Modules\Shared\Domain\ValueObjects;

use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 教師 ID 值物件
 * 封裝教師 ID 的業務邏輯和驗證
 */
class TeacherId
{
    private int $value;

    public function __construct(int $value)
    {
        if ($value <= 0) {
            throw new InvalidOperationException('教師 ID 必須大於 0');
        }
        $this->value = $value;
    }

    /**
     * 生成新的教師 ID
     */
    public static function generate(): self
    {
        return new self(rand(1, 999999));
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
    public function equals(TeacherId $other): bool
    {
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
