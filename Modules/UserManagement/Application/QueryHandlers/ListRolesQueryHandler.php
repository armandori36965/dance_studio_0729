<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\ListRolesQuery;
use Spatie\Permission\Models\Role;

/**
 * 角色列表查詢處理器
 */
class ListRolesQueryHandler
{
    public function handle(ListRolesQuery $query): \Illuminate\Database\Eloquent\Collection
    {
        return Role::withCount('users')
            ->with('permissions')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
