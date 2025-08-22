<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetRoleWithPermissionsQuery;
use Spatie\Permission\Models\Role;

/**
 * 獲取角色及其權限查詢處理器
 */
class GetRoleWithPermissionsQueryHandler
{
    public function handle(GetRoleWithPermissionsQuery $query): ?Role
    {
        return Role::with(['permissions', 'users'])
            ->find($query->getRoleId()->value());
    }
}
