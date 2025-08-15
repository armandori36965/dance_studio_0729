<?php

namespace Modules\CampusManagement\Domain\ValueObjects;

use Modules\CampusManagement\Domain\Exceptions\InvalidCampusNameException;

/**
 * 校區名稱值物件
 * 封裝校區名稱的業務邏輯和驗證
 */
class CampusName
{
    private string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = trim($value);
    }

    /**
     * 驗證校區名稱
     */
    private function validate(string $value): void
    {
        $value = trim($value);
        
        if (empty($value)) {
            throw new InvalidCampusNameException('校區名稱不能為空');
        }

        if (strlen($value) > 100) {
            throw new InvalidCampusNameException('校區名稱不能超過100個字符');
        }

        if (strlen($value) < 2) {
            throw new InvalidCampusNameException('校區名稱不能少於2個字符');
        }
    }

    /**
     * 取得名稱值
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * 比較兩個校區名稱是否相等
     */
    public function equals(CampusName $other): bool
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
