<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetModulePermissionsQuery;
use Spatie\Permission\Models\Permission;

/**
 * 獲取模組權限查詢處理器
 */
class GetModulePermissionsQueryHandler
{
    public function handle(GetModulePermissionsQuery $query): \Illuminate\Database\Eloquent\Collection
    {
        return Permission::where('module', $query->getModule())
            ->orderBy('display_name')
            ->get();
    }
}
