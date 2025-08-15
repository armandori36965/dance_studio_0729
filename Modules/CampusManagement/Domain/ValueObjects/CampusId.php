<?php

namespace Modules\CampusManagement\Domain\ValueObjects;

use Modules\CampusManagement\Domain\Exceptions\InvalidCampusIdException;
use Illuminate\Support\Str;

/**
 * 校區ID值物件
 * 封裝校區ID的業務邏輯和驗證
 */
class CampusId
{
    private string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    /**
     * 生成新的校區ID
     */
    public static function generate(): self
    {
        return new self(Str::uuid()->toString());
    }

    /**
     * 驗證校區ID格式
     */
    private function validate(string $value): void
    {
        if (empty($value)) {
            throw new InvalidCampusIdException('校區ID不能為空');
        }

        if (!Str::isUuid($value)) {
            throw new InvalidCampusIdException('校區ID格式無效');
        }
    }

    /**
     * 取得ID值
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * 比較兩個校區ID是否相等
     */
    public function equals(CampusId $other): bool
    {
        return $this->value === $other->value;
    }

    /**
     * 轉換為字串
     */
    public function __toString(): string
    {
        return $this->value;
    }
}
