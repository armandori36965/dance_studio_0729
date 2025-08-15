<?php

namespace Modules\Shared\Application\Queries;

use Modules\Shared\Application\Query;

class GetFinancialReportQuery implements Query
{
    public function __construct(
        public readonly string $startDate,
        public readonly string $endDate,
        public readonly ?int $campusId = null
    ) {}
}
