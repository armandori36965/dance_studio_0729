<?php

namespace Modules\Reporting\Application\Queries;

use Modules\Reporting\Domain\ValueObjects\ReportId;

/**
 * 獲取報表查詢
 */
class GetReportQuery
{
    public function __construct(
        public readonly ReportId $reportId
    ) {}
}


