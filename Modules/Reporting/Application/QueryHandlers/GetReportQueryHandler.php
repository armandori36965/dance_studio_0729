<?php

namespace Modules\Reporting\Application\QueryHandlers;

use Modules\Reporting\Application\Queries\GetReportQuery;
use Modules\Reporting\Application\DTOs\ReportDTO;
use Modules\Reporting\Domain\Repositories\ReportRepositoryInterface;

/**
 * 獲取報表查詢處理器
 */
class GetReportQueryHandler
{
    public function __construct(
        private readonly ReportRepositoryInterface $reportRepository
    ) {}

    /**
     * 處理獲取報表查詢
     */
    public function handle(GetReportQuery $query): ?ReportDTO
    {
        $report = $this->reportRepository->findById($query->reportId);

        if (!$report) {
            return null;
        }

        return new ReportDTO(
            id: $report->getId()->value(),
            name: $report->getName(),
            type: $report->getType(),
            parameters: $report->getParameters(),
            status: $report->getStatus(),
            filePath: $report->getFilePath(),
            generatedBy: $report->getGeneratedBy()->value(),
            generatedAt: $report->getGeneratedAt(),
            completedAt: $report->getCompletedAt()
        );
    }
}


