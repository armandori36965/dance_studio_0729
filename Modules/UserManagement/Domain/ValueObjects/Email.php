<?php

namespace Modules\UserManagement\Domain\ValueObjects;

use Modules\Shared\Domain\ValueObjects\ValueObject;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * Email 值物件
 * 負責 Email 的驗證和格式化
 */
class Email extends ValueObject
{
    private string $value;

    public function __construct(string $email)
    {
        $this->validate($email);
        $this->value = $this->normalize($email);
    }

    /**
     * 驗證 Email 格式
     */
    private function validate(string $email): void
    {
        if (empty($email)) {
            throw new InvalidOperationException('Email 不能為空');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidOperationException('Email 格式無效');
        }

        if (strlen($email) > 255) {
            throw new InvalidOperationException('Email 長度不能超過 255 個字符');
        }
    }

    /**
     * 標準化 Email
     */
    private function normalize(string $email): string
    {
        return strtolower(trim($email));
    }

    /**
     * 實現 ValueObject 的抽象方法
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * 獲取 Email 值
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * 獲取 Email 的域名部分
     */
    public function getDomain(): string
    {
        $parts = explode('@', $this->value);
        return $parts[1] ?? '';
    }

    /**
     * 獲取 Email 的用戶名部分
     */
    public function getUsername(): string
    {
        $parts = explode('@', $this->value);
        return $parts[0] ?? '';
    }

    /**
     * 檢查是否為特定域名
     */
    public function isFromDomain(string $domain): bool
    {
        return $this->getDomain() === strtolower($domain);
    }

    /**
     * 檢查是否為常見的免費郵箱
     */
    public function isFreeEmail(): bool
    {
        $freeDomains = [
            'gmail.com',
            'yahoo.com',
            'hotmail.com',
            'outlook.com',
            '163.com',
            'qq.com',
            '126.com',
            'sina.com'
        ];

        return in_array($this->getDomain(), $freeDomains);
    }

    /**
     * 比較兩個 Email 是否相等
     */
    public function equals(?ValueObject $other): bool
    {
        if (!$other instanceof Email) {
            return false;
        }

        return $this->value === $other->value;
    }

    /**
     * 轉換為字串
     */
    public function toString(): string
    {
        return $this->value;
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'domain' => $this->getDomain(),
            'username' => $this->getUsername(),
            'is_free_email' => $this->isFreeEmail()
        ];
    }

    /**
     * 魔術方法：轉換為字串
     */
    public function __toString(): string
    {
        return $this->toString();
    }
}
