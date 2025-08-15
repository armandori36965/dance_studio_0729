<?php

namespace Modules\Shared\Application\Queries;

use Modules\Shared\Application\Query;

/**
 * 取得系統事件查詢
 */
class GetSystemEventsQuery implements Query
{
    public function __construct(
        public readonly int $limit = 10,
        public readonly ?string $type = null
    ) {}
}
