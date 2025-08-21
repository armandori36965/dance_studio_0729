<?php

namespace Modules\Reporting\Application\Commands;

use Modules\Reporting\Domain\ValueObjects\ReportId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 生成報表命令
 */
class GenerateReportCommand
{
    public function __construct(
        public readonly ReportId $reportId,
        public readonly string $name,
        public readonly string $type,
        public readonly array $parameters,
        public readonly UserId $generatedBy
    ) {}
}


