<?php

namespace Modules\Shared\Infrastructure\Security;

use Modules\Shared\Domain\Exceptions\AuthorizationException;
use Modules\UserManagement\Infrastructure\Models\User;

/**
 * 權限服務
 * 提供 RBAC 權限檢查功能
 */
class PermissionService
{
    /**
     * 檢查是否有指定權限
     */
    public function hasPermission(string $permission): bool
    {
        /** @var User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        return $user && $user->hasPermissionTo($permission);
    }

    /**
     * 檢查是否有指定角色
     */
    public function hasRole(string $role): bool
    {
        /** @var User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        return $user && $user->hasRole($role);
    }

    /**
     * 檢查是否有校區權限
     */
    public function hasCampusPermission(string $campusId): bool
    {
        /** @var User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        return $user && $user->hasCampusAccess($campusId);
    }

    /**
     * 檢查權限，無權限時拋出異常
     */
    public function checkPermission(string $permission): void
    {
        if (!$this->hasPermission($permission)) {
            throw new AuthorizationException("無權執行操作: $permission");
        }
    }

    /**
     * 檢查角色，無角色時拋出異常
     */
    public function checkRole(string $role): void
    {
        if (!$this->hasRole($role)) {
            throw new AuthorizationException("需要角色: $role");
        }
    }

    /**
     * 檢查校區權限，無權限時拋出異常
     */
    public function checkCampusPermission(string $campusId): void
    {
        if (!$this->hasCampusPermission($campusId)) {
            throw new AuthorizationException("無權訪問校區: $campusId");
        }
    }
}
