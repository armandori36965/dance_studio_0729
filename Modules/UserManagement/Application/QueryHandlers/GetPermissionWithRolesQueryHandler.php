<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetPermissionWithRolesQuery;
use Spatie\Permission\Models\Permission;

/**
 * 獲取權限及其角色查詢處理器
 */
class GetPermissionWithRolesQueryHandler
{
    public function handle(GetPermissionWithRolesQuery $query): ?Permission
    {
        return Permission::with(['roles', 'users'])
            ->find($query->getPermissionId()->value());
    }
}
