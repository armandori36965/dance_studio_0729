<?php

namespace Modules\UserManagement\Console\Commands;

use Illuminate\Console\Command;
use Modules\UserManagement\Infrastructure\Services\UserManagementCacheService;

class ClearUserManagementCacheCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'usermanagement:clear-cache {--type=all : 快取類型 (all, stats, users, roles, permissions)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '清除用戶管理模組的快取';

    /**
     * Execute the console command.
     */
    public function handle(UserManagementCacheService $cacheService): int
    {
        $type = $this->option('type');

        $this->info('開始清除用戶管理快取...');

        switch ($type) {
            case 'stats':
                $this->clearStatsCache($cacheService);
                break;
            case 'users':
                $this->clearUsersCache($cacheService);
                break;
            case 'roles':
                $this->clearRolesCache($cacheService);
                break;
            case 'permissions':
                $this->clearPermissionsCache($cacheService);
                break;
            case 'all':
            default:
                $this->clearAllCache($cacheService);
                break;
        }

        $this->info('快取清除完成！');
        return Command::SUCCESS;
    }

    /**
     * 清除統計快取
     */
    private function clearStatsCache(UserManagementCacheService $cacheService): void
    {
        $this->info('清除統計快取...');
        $cacheService->clearUserCache();
        $this->info('統計快取已清除');
    }

    /**
     * 清除用戶快取
     */
    private function clearUsersCache(UserManagementCacheService $cacheService): void
    {
        $this->info('清除用戶快取...');
        $cacheService->clearUserCache();
        $this->info('用戶快取已清除');
    }

    /**
     * 清除角色快取
     */
    private function clearRolesCache(UserManagementCacheService $cacheService): void
    {
        $this->info('清除角色快取...');
        $cacheService->clearRoleCache();
        $this->info('角色快取已清除');
    }

    /**
     * 清除權限快取
     */
    private function clearPermissionsCache(UserManagementCacheService $cacheService): void
    {
        $this->info('清除權限快取...');
        $cacheService->clearPermissionCache();
        $this->info('權限快取已清除');
    }

    /**
     * 清除所有快取
     */
    private function clearAllCache(UserManagementCacheService $cacheService): void
    {
        $this->info('清除所有快取...');
        $cacheService->clearAllCache();
        $this->info('所有快取已清除');
    }
}
