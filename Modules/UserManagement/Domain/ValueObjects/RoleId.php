<?php

namespace Modules\UserManagement\Domain\ValueObjects;

use Modules\Shared\Domain\ValueObjects\ValueObject;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 角色 ID 值物件
 * 負責角色 ID 的驗證和管理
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
     * 從字串創建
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
        return new self(uniqid('role_', true));
    }

    /**
     * 驗證角色 ID 格式
     */
    private function validate(string $roleId): void
    {
        if (empty($roleId)) {
            throw new InvalidOperationException('角色 ID 不能為空');
        }

        if (strlen($roleId) > 50) {
            throw new InvalidOperationException('角色 ID 長度不能超過 50 個字符');
        }

        // 檢查格式：只能包含字母、數字、底線和連字符
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $roleId)) {
            throw new InvalidOperationException('角色 ID 只能包含字母、數字、底線和連字符');
        }
    }

    /**
     * 實現 ValueObject 的抽象方法
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * 獲取角色 ID 值
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * 檢查是否為預定義角色
     */
    public function isPredefined(): bool
    {
        $predefinedRoles = [
            'super_admin',
            'admin',
            'teacher',
            'student',
            'guest'
        ];

        return in_array($this->value, $predefinedRoles);
    }

    /**
     * 獲取角色類型
     */
    public function getRoleType(): string
    {
        if ($this->value === 'super_admin') {
            return 'super_admin';
        }

        if ($this->value === 'admin') {
            return 'admin';
        }

        if ($this->value === 'teacher') {
            return 'teacher';
        }

        if ($this->value === 'student') {
            return 'student';
        }

        if ($this->value === 'guest') {
            return 'guest';
        }

        return 'custom';
    }

    /**
     * 檢查是否有管理員權限
     */
    public function hasAdminPrivileges(): bool
    {
        return in_array($this->value, ['super_admin', 'admin']);
    }

    /**
     * 檢查是否有超級管理員權限
     */
    public function hasSuperAdminPrivileges(): bool
    {
        return $this->value === 'super_admin';
    }

    /**
     * 檢查是否有教師權限
     */
    public function hasTeacherPrivileges(): bool
    {
        return in_array($this->value, ['super_admin', 'admin', 'teacher']);
    }

    /**
     * 檢查是否有學生權限
     */
    public function hasStudentPrivileges(): bool
    {
        return in_array($this->value, ['student', 'guest']);
    }

    /**
     * 獲取角色顯示名稱
     */
    public function getDisplayName(): string
    {
        $displayNames = [
            'super_admin' => '超級管理員',
            'admin' => '管理員',
            'teacher' => '教師',
            'student' => '學生',
            'guest' => '訪客'
        ];

        return $displayNames[$this->value] ?? '自定義角色';
    }

    /**
     * 獲取角色描述
     */
    public function getDescription(): string
    {
        $descriptions = [
            'super_admin' => '擁有系統所有權限的超級管理員',
            'admin' => '擁有管理權限的管理員',
            'teacher' => '可以管理課程和學生的教師',
            'student' => '可以查看課程和出勤記錄的學生',
            'guest' => '只能查看公開資訊的訪客'
        ];

        return $descriptions[$this->value] ?? '自定義角色';
    }

    /**
     * 比較兩個角色 ID 是否相等
     */
    public function equals(?ValueObject $other): bool
    {
        if (!$other instanceof RoleId) {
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
            'type' => $this->getRoleType(),
            'display_name' => $this->getDisplayName(),
            'description' => $this->getDescription(),
            'is_predefined' => $this->isPredefined(),
            'has_admin_privileges' => $this->hasAdminPrivileges(),
            'has_super_admin_privileges' => $this->hasSuperAdminPrivileges(),
            'has_teacher_privileges' => $this->hasTeacherPrivileges(),
            'has_student_privileges' => $this->hasStudentPrivileges()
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
