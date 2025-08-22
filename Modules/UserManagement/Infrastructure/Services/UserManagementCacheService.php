<?php

namespace Modules\UserManagement\Infrastructure\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\UserManagement\Infrastructure\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserManagementCacheService
{
    private const CACHE_TTL = 3600; // 1小時
    private const STATS_CACHE_TTL = 1800; // 30分鐘
    private const USER_CACHE_TTL = 1800; // 30分鐘

    /**
     * 獲取用戶管理統計數據（快取）
     */
    public function getStats(): array
    {
        return Cache::remember('usermanagement.stats', self::STATS_CACHE_TTL, function () {
            return [
                'total_users' => User::count(),
                'active_users' => User::where('status', 'active')->count(),
                'total_roles' => Role::count(),
                'total_permissions' => Permission::count(),
            ];
        });
    }

    /**
     * 獲取最近用戶（快取）
     */
    public function getRecentUsers(int $limit = 5): array
    {
        return Cache::remember("usermanagement.recent_users.{$limit}", self::USER_CACHE_TTL, function () use ($limit) {
            return User::select('id', 'name', 'email', 'created_at')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'created_at' => $user->created_at->format('Y-m-d H:i'),
                    ];
                })
                ->toArray();
        });
    }

    /**
     * 獲取所有用戶（快取）
     */
    public function getAllUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('usermanagement.all_users', self::USER_CACHE_TTL, function () {
            return User::with('roles')
                ->orderBy('created_at', 'desc')
                ->get();
        });
    }

    /**
     * 獲取所有角色（快取）
     */
    public function getAllRoles(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('usermanagement.all_roles', self::CACHE_TTL, function () {
            return Role::withCount('users')
                ->with('permissions')
                ->orderBy('created_at', 'desc')
                ->get();
        });
    }

    /**
     * 獲取所有權限（快取）
     */
    public function getAllPermissions(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('usermanagement.all_permissions', self::CACHE_TTL, function () {
            return Permission::with('roles')
                ->orderBy('created_at', 'desc')
                ->get();
        });
    }

    /**
     * 獲取用戶詳情（快取）
     */
    public function getUserDetails(int $userId): ?User
    {
        return Cache::remember("usermanagement.user.{$userId}", self::USER_CACHE_TTL, function () use ($userId) {
            return User::with(['roles', 'permissions'])->find($userId);
        });
    }

    /**
     * 獲取角色詳情（快取）
     */
    public function getRoleDetails(int $roleId): ?Role
    {
        return Cache::remember("usermanagement.role.{$roleId}", self::CACHE_TTL, function () use ($roleId) {
            return Role::with(['users', 'permissions'])->find($roleId);
        });
    }

    /**
     * 獲取權限詳情（快取）
     */
    public function getPermissionDetails(int $permissionId): ?Permission
    {
        return Cache::remember("usermanagement.permission.{$permissionId}", self::CACHE_TTL, function () use ($permissionId) {
            return Permission::with(['roles', 'users'])->find($permissionId);
        });
    }

    /**
     * 清除用戶相關快取
     */
    public function clearUserCache(int $userId = null): void
    {
        if ($userId) {
            Cache::forget("usermanagement.user.{$userId}");
        }
        Cache::forget('usermanagement.all_users');
        Cache::forget('usermanagement.recent_users.5');
        Cache::forget('usermanagement.stats');
    }

    /**
     * 清除角色相關快取
     */
    public function clearRoleCache(int $roleId = null): void
    {
        if ($roleId) {
            Cache::forget("usermanagement.role.{$roleId}");
        }
        Cache::forget('usermanagement.all_roles');
        Cache::forget('usermanagement.stats');
    }

    /**
     * 清除權限相關快取
     */
    public function clearPermissionCache(int $permissionId = null): void
    {
        if ($permissionId) {
            Cache::forget("usermanagement.permission.{$permissionId}");
        }
        Cache::forget('usermanagement.all_permissions');
        Cache::forget('usermanagement.stats');
    }

    /**
     * 清除所有用戶管理快取
     */
    public function clearAllCache(): void
    {
        Cache::forget('usermanagement.stats');
        Cache::forget('usermanagement.all_users');
        Cache::forget('usermanagement.all_roles');
        Cache::forget('usermanagement.all_permissions');
        Cache::forget('usermanagement.recent_users.5');

        // 清除所有用戶詳情快取
        $userIds = User::pluck('id');
        foreach ($userIds as $userId) {
            Cache::forget("usermanagement.user.{$userId}");
        }

        // 清除所有角色詳情快取
        $roleIds = Role::pluck('id');
        foreach ($roleIds as $roleId) {
            Cache::forget("usermanagement.role.{$roleId}");
        }

        // 清除所有權限詳情快取
        $permissionIds = Permission::pluck('id');
        foreach ($permissionIds as $permissionId) {
            Cache::forget("usermanagement.permission.{$permissionId}");
        }
    }

    /**
     * 獲取快取統計信息
     */
    public function getCacheStats(): array
    {
        $keys = [
            'usermanagement.stats',
            'usermanagement.all_users',
            'usermanagement.all_roles',
            'usermanagement.all_permissions',
            'usermanagement.recent_users.5',
        ];

        $stats = [];
        foreach ($keys as $key) {
            $stats[$key] = Cache::has($key);
        }

        return $stats;
    }
}
