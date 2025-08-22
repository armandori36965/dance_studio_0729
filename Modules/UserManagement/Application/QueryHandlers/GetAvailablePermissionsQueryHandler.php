<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetAvailablePermissionsQuery;
use Spatie\Permission\Models\Permission;

/**
 * 獲取可用權限列表查詢處理器
 */
class GetAvailablePermissionsQueryHandler
{
    public function handle(GetAvailablePermissionsQuery $query): \Illuminate\Database\Eloquent\Collection
    {
        $permissionsQuery = Permission::query();

        if ($query->getModule()) {
            $permissionsQuery->where('module', $query->getModule());
        }

        return $permissionsQuery->orderBy('module')->orderBy('display_name')->get();
    }
}
