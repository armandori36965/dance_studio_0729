<?php

namespace Modules\Reporting\Application\CommandHandlers;

use Modules\Reporting\Application\Commands\GenerateReportCommand;
use Modules\Reporting\Application\DTOs\ReportDTO;
use Modules\Reporting\Domain\Entities\Report;
use Modules\Reporting\Domain\Repositories\ReportRepositoryInterface;
use Modules\Shared\Application\EventBus;
use Illuminate\Support\Facades\Log;

/**
 * 生成報表命令處理器
 */
class GenerateReportCommandHandler
{
    public function __construct(
        private readonly ReportRepositoryInterface $reportRepository,
        private readonly EventBus $eventBus
    ) {}

    /**
     * 處理生成報表命令
     */
    public function handle(GenerateReportCommand $command): ReportDTO
    {
        // 創建報表實體
        $report = new Report(
            id: $command->reportId,
            name: $command->name,
            type: $command->type,
            parameters: $command->parameters,
            generatedBy: $command->generatedBy
        );

        // 儲存報表
        $this->reportRepository->save($report);

        // 記錄日誌
        Log::info('報表生成命令已處理', [
            'report_id' => $command->reportId->value(),
            'type' => $command->type,
            'generated_by' => $command->generatedBy->value()
        ]);

        // 返回 DTO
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


