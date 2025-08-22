<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\ListPermissionsQuery;
use Spatie\Permission\Models\Permission;

/**
 * 權限列表查詢處理器
 */
class ListPermissionsQueryHandler
{
    public function handle(ListPermissionsQuery $query): \Illuminate\Database\Eloquent\Collection
    {
        return Permission::with('roles')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
