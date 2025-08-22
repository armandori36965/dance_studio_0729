<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;

/**
 * 獲取最近用戶查詢
 */
class GetRecentUsersQuery implements Query
{
    public function __construct(
        private readonly int $limit = 5
    ) {}

    public function getLimit(): int
    {
        return $this->limit;
    }
}
