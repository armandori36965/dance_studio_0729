<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;

class GetUserStatsQuery implements Query
{
    public function __construct()
    {
        // 無需參數，獲取所有統計數據
    }
}
