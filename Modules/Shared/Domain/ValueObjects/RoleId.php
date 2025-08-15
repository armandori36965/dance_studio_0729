<?php

namespace Modules\Shared\Domain\ValueObjects;

use Modules\Shared\Domain\Exceptions\DomainException;
use Modules\Shared\Domain\Entities\ValueObject;

/**
 * 角色 ID 值物件
 * 用於表示系統中的角色識別碼
 */
class RoleId extends ValueObject
{
    private string $value;

    public function __construct(string $roleId)
    {
        $this->validate($roleId);
        $this->value = $roleId;
    }

    /**
     * 從字串創建 RoleId
     */
    public static function fromString(string $roleId): self
    {
        return new self($roleId);
    }

    /**
     * 生成新的角色 ID
     */
    public static function generate(): self
    {
        return new self('role_' . uniqid());
    }

    /**
     * 獲取值
     */
    public function getValue(): string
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
     * 驗證角色 ID
     */
    private function validate(string $roleId): void
    {
        if (empty($roleId)) {
            throw new DomainException('角色 ID 不能為空', 'INVALID_ROLE_ID', ['role_id' => $roleId]);
        }

        if (strlen($roleId) > 50) {
            throw new DomainException('角色 ID 長度不能超過 50 個字符', 'INVALID_ROLE_ID', ['role_id' => $roleId]);
        }

        // 只允許字母、數字、底線和連字符
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $roleId)) {
            throw new DomainException('角色 ID 只能包含字母、數字、底線和連字符', 'INVALID_ROLE_ID', ['role_id' => $roleId]);
        }
    }

    /**
     * 檢查是否為超級管理員
     */
    public function isSuperAdmin(): bool
    {
        return $this->value === 'super_admin';
    }

    /**
     * 檢查是否為管理員
     */
    public function isAdmin(): bool
    {
        return in_array($this->value, ['super_admin', 'admin']);
    }

    /**
     * 檢查是否為教師
     */
    public function isTeacher(): bool
    {
        return in_array($this->value, ['teacher', 'senior_teacher']);
    }

    /**
     * 檢查是否為學生
     */
    public function isStudent(): bool
    {
        return $this->value === 'student';
    }

    /**
     * 獲取顯示名稱
     */
    public function getDisplayName(): string
    {
        $names = [
            'super_admin' => '超級管理員',
            'admin' => '管理員',
            'teacher' => '教師',
            'senior_teacher' => '資深教師',
            'student' => '學生',
        ];

        return $names[$this->value] ?? $this->value;
    }

    /**
     * 比較是否相等
     */
    public function equals(ValueObject $other): bool
    {
        if (!$other instanceof RoleId) {
            return false;
        }

        return $this->value === $other->value;
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'display_name' => $this->getDisplayName(),
            'is_admin' => $this->isAdmin(),
            'is_teacher' => $this->isTeacher(),
            'is_student' => $this->isStudent(),
        ];
    }
}
