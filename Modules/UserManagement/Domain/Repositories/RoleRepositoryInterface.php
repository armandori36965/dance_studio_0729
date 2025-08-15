<?php

namespace Modules\UserManagement\Domain\Repositories;

use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\UserManagement\Domain\Entities\Role;

/**
 * 角色倉儲介面
 */
interface RoleRepositoryInterface
{
    /**
     * 根據 ID 查找角色
     */
    public function findById(RoleId $roleId): ?Role;

    /**
     * 根據名稱查找角色
     */
    public function findByName(string $name): ?Role;

    /**
     * 查找所有角色
     */
    public function findAll(): array;

    /**
     * 查找啟用的角色
     */
    public function findActive(): array;

    /**
     * 保存角色
     */
    public function save(Role $role): void;

    /**
     * 刪除角色
     */
    public function delete(RoleId $roleId): void;

    /**
     * 檢查角色是否存在
     */
    public function exists(RoleId $roleId): bool;

    /**
     * 檢查角色名稱是否存在
     */
    public function nameExists(string $name): bool;

    /**
     * 根據權限查找角色
     */
    public function findByPermission(string $permission): array;
}
