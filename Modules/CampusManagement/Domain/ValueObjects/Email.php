<?php

namespace Modules\CampusManagement\Domain\ValueObjects;

use Modules\CampusManagement\Domain\Exceptions\InvalidEmailException;

/**
 * Email值物件
 * 封裝Email的業務邏輯和驗證
 */
class Email
{
    private string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = strtolower(trim($value));
    }

    /**
     * 驗證Email
     */
    private function validate(string $value): void
    {
        $value = trim($value);
        
        if (empty($value)) {
            throw new InvalidEmailException('Email不能為空');
        }

        if (strlen($value) > 255) {
            throw new InvalidEmailException('Email不能超過255個字符');
        }

        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailException('Email格式無效');
        }
    }

    /**
     * 取得Email值
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * 取得Email域名
     */
    public function domain(): string
    {
        return substr(strrchr($this->value, '@'), 1);
    }

    /**
     * 取得Email用戶名部分
     */
    public function username(): string
    {
        return strstr($this->value, '@', true);
    }

    /**
     * 比較兩個Email是否相等
     */
    public function equals(Email $other): bool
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
