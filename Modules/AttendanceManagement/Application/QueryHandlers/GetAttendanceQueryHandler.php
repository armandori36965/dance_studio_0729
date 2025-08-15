<?php

namespace Modules\AttendanceManagement\Application\QueryHandlers;

use Modules\AttendanceManagement\Application\Queries\GetAttendanceQuery;
use Modules\AttendanceManagement\Application\DTOs\AttendanceDTO;
use Modules\AttendanceManagement\Domain\Repositories\AttendanceRepositoryInterface;
use Modules\Shared\Application\QueryHandler;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\AuthorizationException;

/**
 * 取得出勤記錄 Query Handler
 */
class GetAttendanceQueryHandler implements QueryHandler
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $attendanceRepository,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(GetAttendanceQuery $query): ?AttendanceDTO
    {
        // 檢查權限
        if (!$this->permissionService->hasPermission('attendancemanagement.view')) {
            throw new AuthorizationException('無權查看出勤記錄');
        }

        $attendance = $this->attendanceRepository->findById($query->attendanceId);

        if (!$attendance) {
            return null;
        }

        return AttendanceDTO::fromEntity($attendance);
    }
}
