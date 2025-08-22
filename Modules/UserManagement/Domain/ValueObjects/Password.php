<?php

namespace Modules\UserManagement\Domain\ValueObjects;

use Modules\Shared\Domain\ValueObjects\ValueObject;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 密碼值物件
 * 負責密碼的驗證、加密和安全性檢查
 */
class Password extends ValueObject
{
    private string $hashedValue;
    private bool $isHashed;

    public function __construct(string $password, bool $isHashed = false)
    {
        if ($isHashed) {
            $this->hashedValue = $password;
            $this->isHashed = true;
        } else {
            $this->validate($password);
            $this->hashedValue = $this->hash($password);
            $this->isHashed = true;
        }
    }

    /**
     * 從明文密碼創建
     */
    public static function fromPlainText(string $password): self
    {
        return new self($password, false);
    }

    /**
     * 從雜湊密碼創建
     */
    public static function fromHash(string $hash): self
    {
        return new self($hash, true);
    }

    /**
     * 驗證密碼強度
     */
    private function validate(string $password): void
    {
        if (empty($password)) {
            throw new InvalidOperationException('密碼不能為空');
        }

        if (strlen($password) < 8) {
            throw new InvalidOperationException('密碼長度至少需要 8 個字符');
        }

        if (strlen($password) > 128) {
            throw new InvalidOperationException('密碼長度不能超過 128 個字符');
        }

        // 檢查密碼複雜度
        if (!$this->meetsComplexityRequirements($password)) {
            throw new InvalidOperationException('密碼必須包含大小寫字母、數字和特殊字符');
        }

        // 檢查常見弱密碼
        if ($this->isCommonPassword($password)) {
            throw new InvalidOperationException('密碼過於常見，請選擇更安全的密碼');
        }
    }

    /**
     * 檢查密碼複雜度要求
     */
    private function meetsComplexityRequirements(string $password): bool
    {
        // 至少包含一個大寫字母
        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }

        // 至少包含一個小寫字母
        if (!preg_match('/[a-z]/', $password)) {
            return false;
        }

        // 至少包含一個數字
        if (!preg_match('/[0-9]/', $password)) {
            return false;
        }

        // 至少包含一個特殊字符
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            return false;
        }

        return true;
    }

    /**
     * 檢查是否為常見弱密碼
     */
    private function isCommonPassword(string $password): bool
    {
        $commonPasswords = [
            'password',
            '123456',
            '123456789',
            'qwerty',
            'abc123',
            'password123',
            'admin',
            'letmein',
            'welcome',
            'monkey',
            'dragon',
            'master',
            'football',
            'basketball',
            'baseball',
            'superman',
            'batman',
            'spiderman',
            'ironman',
            'captain'
        ];

        return in_array(strtolower($password), $commonPasswords);
    }

    /**
     * 雜湊密碼
     */
    private function hash(string $password): string
    {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 3
        ]);
    }

    /**
     * 驗證密碼
     */
    public function verify(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->hashedValue);
    }

    /**
     * 檢查密碼是否需要重新雜湊
     */
    public function needsRehash(): bool
    {
        return password_needs_rehash($this->hashedValue, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 3
        ]);
    }

    /**
     * 實現 ValueObject 的抽象方法
     */
    public function value(): string
    {
        return $this->hashedValue;
    }

    /**
     * 獲取雜湊值
     */
    public function getHash(): string
    {
        return $this->hashedValue;
    }

    /**
     * 獲取密碼強度評分
     */
    public function getStrengthScore(string $plainPassword): int
    {
        $score = 0;

        // 長度分數
        $length = strlen($plainPassword);
        if ($length >= 8) $score += 1;
        if ($length >= 12) $score += 1;
        if ($length >= 16) $score += 1;

        // 字符類型分數
        if (preg_match('/[a-z]/', $plainPassword)) $score += 1;
        if (preg_match('/[A-Z]/', $plainPassword)) $score += 1;
        if (preg_match('/[0-9]/', $plainPassword)) $score += 1;
        if (preg_match('/[^A-Za-z0-9]/', $plainPassword)) $score += 1;

        // 複雜度分數
        if ($this->meetsComplexityRequirements($plainPassword)) $score += 2;

        // 避免常見密碼
        if (!$this->isCommonPassword($plainPassword)) $score += 1;

        return min($score, 10); // 最高 10 分
    }

    /**
     * 獲取密碼強度描述
     */
    public function getStrengthDescription(string $plainPassword): string
    {
        $score = $this->getStrengthScore($plainPassword);

        if ($score >= 8) return '非常強';
        if ($score >= 6) return '強';
        if ($score >= 4) return '中等';
        if ($score >= 2) return '弱';
        return '非常弱';
    }

    /**
     * 比較兩個密碼是否相等
     */
    public function equals(?ValueObject $other): bool
    {
        if (!$other instanceof Password) {
            return false;
        }

        return $this->hashedValue === $other->hashedValue;
    }

    /**
     * 轉換為字串（返回雜湊值）
     */
    public function toString(): string
    {
        return $this->hashedValue;
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'hash' => $this->hashedValue,
            'is_hashed' => $this->isHashed,
            'needs_rehash' => $this->needsRehash()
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
