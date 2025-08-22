<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetUserManagementStatsQuery;

use Modules\UserManagement\Infrastructure\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * 用戶管理統計數據查詢處理器
 */
class GetUserManagementStatsQueryHandler
{
    public function handle(GetUserManagementStatsQuery $query): array
    {
        return [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'total_roles' => Role::count(),
            'total_permissions' => Permission::count(),
        ];
    }
}
