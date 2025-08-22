<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetPermissionQuery;
use Spatie\Permission\Models\Permission;

/**
 * 獲取單個權限查詢處理器
 */
class GetPermissionQueryHandler
{
    public function handle(GetPermissionQuery $query): ?Permission
    {
        return Permission::with(['roles', 'users'])
            ->find($query->getPermissionId()->value());
    }
}
