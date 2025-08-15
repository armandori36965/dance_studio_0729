<?php

namespace Modules\AttendanceManagement\Application\QueryHandlers;

use Modules\AttendanceManagement\Application\Queries\GetAttendanceStatisticsQuery;
use Modules\AttendanceManagement\Application\DTOs\AttendanceStatisticsDTO;
use Modules\AttendanceManagement\Domain\Repositories\AttendanceRepositoryInterface;
use Modules\Shared\Application\QueryHandler;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 出勤統計查詢處理器
 */
class GetAttendanceStatisticsQueryHandler implements QueryHandler
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $attendanceRepository,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(GetAttendanceStatisticsQuery $query): AttendanceStatisticsDTO
    {
        // 檢查權限
        if (!$this->permissionService->hasPermission('attendancemanagement.report')) {
            throw new \Modules\Shared\Domain\Exceptions\AuthorizationException('無權查看出勤報表');
        }

        // 獲取出勤統計資料
        $statistics = $this->attendanceRepository->getStatistics(
            $query->courseId,
            $query->studentId,
            $query->startDate,
            $query->endDate
        );

        return AttendanceStatisticsDTO::fromArray($statistics);
    }
}
