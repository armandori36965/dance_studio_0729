<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;

/**
 * 獲取用戶管理統計數據查詢
 */
class GetUserManagementStatsQuery implements Query
{
    public function __construct()
    {
        // 無需參數的統計查詢
    }
}
