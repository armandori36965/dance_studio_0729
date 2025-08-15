<?php

namespace Modules\Shared\Application\Queries;

use Modules\Shared\Application\Query;

/**
 * 取得儀表板統計資料查詢
 */
class GetDashboardStatsQuery implements Query
{
    public function __construct(
        public readonly ?string $startDate = null,
        public readonly ?string $endDate = null
    ) {}
}
