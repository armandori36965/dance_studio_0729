<?php

namespace Modules\CampusManagement\Domain\ValueObjects;

use Modules\CampusManagement\Domain\Exceptions\InvalidAddressException;

/**
 * 地址值物件
 * 封裝地址的業務邏輯和驗證
 */
class Address
{
    private string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = trim($value);
    }

    /**
     * 驗證地址
     */
    private function validate(string $value): void
    {
        $value = trim($value);
        
        if (empty($value)) {
            throw new InvalidAddressException('地址不能為空');
        }

        if (strlen($value) > 500) {
            throw new InvalidAddressException('地址不能超過500個字符');
        }

        if (strlen($value) < 5) {
            throw new InvalidAddressException('地址不能少於5個字符');
        }
    }

    /**
     * 取得地址值
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * 比較兩個地址是否相等
     */
    public function equals(Address $other): bool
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
