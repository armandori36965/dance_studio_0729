<?php

namespace Modules\UserManagement\Domain\Entities;

use Modules\Shared\Domain\Entities\AggregateRoot;
use Modules\Shared\Domain\ValueObjects\RoleId;
use Modules\UserManagement\Domain\Events\RoleCreated;
use Modules\UserManagement\Domain\Events\RoleUpdated;
use Modules\UserManagement\Domain\Events\RoleDeleted;

/**
 * 角色聚合根
 */
class Role extends AggregateRoot
{
    private string $name;
    private string $displayName;
    private string $description;
    private bool $isActive;
    private array $permissions;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;

    /**
     * 私有建構函數，強制使用工廠方法
     */
    private function __construct() {}

    /**
     * 創建新角色
     */
    public static function create(
        string $name,
        string $displayName,
        string $description = '',
        array $permissions = []
    ): self {
        // 驗證角色名稱不能為空
        if (empty(trim($name))) {
            throw new \InvalidArgumentException('角色名稱不能為空');
        }

        // 驗證顯示名稱不能為空
        if (empty(trim($displayName))) {
            throw new \InvalidArgumentException('顯示名稱不能為空');
        }

        $role = new self();
        $role->setId(RoleId::generate());
        $role->name = trim($name);
        $role->displayName = trim($displayName);
        $role->description = $description;
        $role->isActive = true;
        $role->permissions = $permissions;
        $role->createdAt = new \DateTimeImmutable();
        $role->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $role->recordEvent(new RoleCreated(
            $role->getId(),
            $role->name,
            $role->displayName
        ));

        return $role;
    }

    /**
     * 從現有資料重建角色
     */
    public static function reconstruct(
        RoleId $id,
        string $name,
        string $displayName,
        string $description,
        bool $isActive,
        array $permissions,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $updatedAt
    ): self {
        $role = new self();
        $role->setId($id);
        $role->name = $name;
        $role->displayName = $displayName;
        $role->description = $description;
        $role->isActive = $isActive;
        $role->permissions = $permissions;
        $role->createdAt = $createdAt;
        $role->updatedAt = $updatedAt;

        return $role;
    }

    /**
     * 更新角色資訊
     */
    public function update(
        string $displayName,
        string $description,
        array $permissions
    ): void {
        $this->displayName = $displayName;
        $this->description = $description;
        $this->permissions = $permissions;
        $this->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $this->recordEvent(new RoleUpdated(
            $this->getId(),
            $this->name,
            $this->displayName
        ));
    }

    /**
     * 啟用角色
     */
    public function activate(): void
    {
        if ($this->isActive) {
            return;
        }

        $this->isActive = true;
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new RoleUpdated(
            $this->getId(),
            $this->name,
            $this->displayName
        ));
    }

    /**
     * 停用角色
     */
    public function deactivate(): void
    {
        if (!$this->isActive) {
            return;
        }

        $this->isActive = false;
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new RoleUpdated(
            $this->getId(),
            $this->name,
            $this->displayName
        ));
    }

    /**
     * 刪除角色
     */
    public function delete(): void
    {
        $this->recordEvent(new RoleDeleted(
            $this->getId(),
            $this->name
        ));
    }

    /**
     * 檢查是否有指定權限
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions);
    }

    /**
     * 添加權限
     */
    public function addPermission(string $permission): void
    {
        if (!$this->hasPermission($permission)) {
            $this->permissions[] = $permission;
            $this->updatedAt = new \DateTimeImmutable();

            $this->recordEvent(new RoleUpdated(
                $this->getId(),
                $this->name,
                $this->displayName
            ));
        }
    }

    /**
     * 移除權限
     */
    public function removePermission(string $permission): void
    {
        $key = array_search($permission, $this->permissions);
        if ($key !== false) {
            unset($this->permissions[$key]);
            $this->permissions = array_values($this->permissions);
            $this->updatedAt = new \DateTimeImmutable();

            $this->recordEvent(new RoleUpdated(
                $this->getId(),
                $this->name,
                $this->displayName
            ));
        }
    }

    // Getters
    public function id(): RoleId
    {
        return $this->getId();
    }

    public function name(): string
    {
        return $this->name;
    }

    public function displayName(): string
    {
        return $this->displayName;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function permissions(): array
    {
        return $this->permissions;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
