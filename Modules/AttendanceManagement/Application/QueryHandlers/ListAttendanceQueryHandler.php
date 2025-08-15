<?php

namespace Modules\AttendanceManagement\Application\QueryHandlers;

use Modules\AttendanceManagement\Application\Queries\ListAttendanceQuery;
use Modules\AttendanceManagement\Application\DTOs\AttendanceDTO;
use Modules\AttendanceManagement\Domain\Repositories\AttendanceRepositoryInterface;
use Modules\Shared\Application\QueryHandler;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\AuthorizationException;

/**
 * 列出出勤記錄 Query Handler
 */
class ListAttendanceQueryHandler implements QueryHandler
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $attendanceRepository,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(ListAttendanceQuery $query): array
    {
        // 檢查權限
        if (!$this->permissionService->hasPermission('attendancemanagement.list')) {
            throw new AuthorizationException('無權查看出勤記錄列表');
        }

        $filters = [];
        
        if ($query->studentId) {
            $filters['student_id'] = $query->studentId->value();
        }
        
        if ($query->courseId) {
            $filters['course_id'] = $query->courseId->value();
        }
        
        if ($query->startDate) {
            $filters['start_date'] = $query->startDate;
        }
        
        if ($query->endDate) {
            $filters['end_date'] = $query->endDate;
        }
        
        if ($query->status) {
            $filters['status'] = $query->status;
        }

        $attendances = $this->attendanceRepository->findPaginated(
            page: $query->page,
            perPage: $query->perPage,
            filters: $filters
        );

        return array_map(
            fn($attendance) => AttendanceDTO::fromEntity($attendance),
            $attendances
        );
    }
}
