<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetRoleQuery;
use Spatie\Permission\Models\Role;

/**
 * 獲取單個角色查詢處理器
 */
class GetRoleQueryHandler
{
    public function handle(GetRoleQuery $query): ?Role
    {
        return Role::with('permissions', 'users')
            ->find($query->getRoleId()->value());
    }
}
