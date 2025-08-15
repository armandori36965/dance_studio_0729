<?php

namespace Modules\Shared\Infrastructure\Security;

use Illuminate\Support\Facades\Auth;
use Modules\Shared\Domain\Exceptions\AuthorizationException;
use Modules\Shared\Domain\Constants\PermissionConstants;
use Modules\Shared\Domain\Entities\Role;
use Modules\Shared\Domain\Entities\Permission;
use Modules\UserManagement\Infrastructure\Models\User;

/**
 * 權限服務
 * 提供 RBAC 權限檢查功能
 * 使用自定義角色權限系統
 */
class PermissionService
{
    /**
     * 檢查使用者是否有指定權限
     */
    public function hasPermission(string $permission): bool
    {
        /** @var User|null $user */
        $user = Auth::user();
        
        // 如果沒有通過 Auth 認證，檢查 session 認證
        if (!$user && session('auth')) {
            // 簡單認證：管理員擁有所有權限
            $userEmail = session('user');
            if (in_array($userEmail, ['admin@dancestudio.com'])) {
                return true;
            }
            return false;
        }
        
        if (!$user) {
            return false;
        }
        
        // 超級管理員擁有所有權限
        if ($this->hasRole('super_admin')) {
            return true;
        }
        
        // 使用 Spatie Permission 的 hasPermissionTo 方法，但處理權限不存在的情況
        try {
            return $user->hasPermissionTo($permission);
        } catch (\Spatie\Permission\Exceptions\PermissionDoesNotExist $e) {
            // 權限不存在時返回 false
            return false;
        }
    }

    /**
     * 檢查使用者是否有指定角色
     */
    public function hasRole(string $role): bool
    {
        /** @var User|null $user */
        $user = Auth::user();
        
        // 如果沒有通過 Auth 認證，檢查 session 認證
        if (!$user && session('auth')) {
            // 簡單認證：檢查 session 中的角色
            $userEmail = session('user');
            if ($userEmail === 'admin@dancestudio.com' && $role === 'super_admin') {
                return true;
            }
            return false;
        }
        
        if (!$user) {
            return false;
        }
        
        // 使用 Spatie Permission 的 hasRole 方法，但處理角色不存在的情況
        try {
            return $user->hasRole($role);
        } catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $e) {
            // 角色不存在時返回 false
            return false;
        }
    }

    /**
     * 檢查使用者是否有校區權限
     */
    public function hasCampusPermission(string $campusId): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }
        
        // 超級管理員擁有所有校區權限
        if ($this->hasRole('super_admin')) {
            return true;
        }
        
        // 檢查使用者是否有校區管理權限
        return $this->hasPermission('campusmanagement.create');
    }

    /**
     * 檢查權限並拋出異常（如果沒有權限）
     */
    public function checkPermission(string $permission): void
    {
        if (!$this->hasPermission($permission)) {
            throw AuthorizationException::insufficientPermission($permission);
        }
    }

    /**
     * 檢查角色並拋出異常（如果沒有角色）
     */
    public function checkRole(string $role): void
    {
        if (!$this->hasRole($role)) {
            throw AuthorizationException::insufficientRole($role);
        }
    }

    /**
     * 檢查校區權限並拋出異常（如果沒有權限）
     */
    public function checkCampusPermission(string $campusId): void
    {
        if (!$this->hasCampusPermission($campusId)) {
            throw AuthorizationException::insufficientCampusPermission($campusId);
        }
    }

    /**
     * 獲取當前使用者的所有權限
     */
    public function getUserPermissions(): array
    {
        $user = Auth::user();
        if (!$user) {
            return [];
        }
        
        // 使用單一角色關聯
        if ($user->role && $user->role->permissions) {
            return $user->role->permissions->pluck('name')->toArray();
        }
        
        return [];
    }

    /**
     * 獲取當前使用者的所有角色
     */
    public function getUserRoles(): array
    {
        $user = Auth::user();
        if (!$user) {
            return [];
        }
        
        // 使用單一角色關聯
        return $user->role ? [$user->role->name] : [];
    }

    /**
     * 獲取當前使用者可以訪問的校區
     */
    public function getUserCampuses(): array
    {
        $user = Auth::user();
        if (!$user) {
            return [];
        }
        
        // 暫時返回空陣列，需要實作校區獲取邏輯
        return [];
    }
}
