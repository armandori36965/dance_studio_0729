<?php

namespace Modules\CampusManagement\Application\Queries;

use Modules\Shared\Application\Query;

/**
 * 列出校區查詢
 */
class ListCampusesQuery implements Query
{
    public function __construct(
        public readonly bool $includeDeleted = false,
        public readonly ?string $status = null,
        public readonly int $page = 1,
        public readonly int $perPage = 15
    ) {}
}
