<?php

namespace Modules\AttendanceManagement\Application\CommandHandlers;

use Modules\AttendanceManagement\Application\Commands\MarkAttendanceCommand;
use Modules\AttendanceManagement\Application\DTOs\AttendanceDTO;
use Modules\AttendanceManagement\Domain\Entities\Attendance;
use Modules\AttendanceManagement\Domain\Repositories\AttendanceRepositoryInterface;
use Modules\Shared\Application\CommandHandler;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\AuthorizationException;

/**
 * 標記出勤 Command Handler
 */
class MarkAttendanceCommandHandler implements CommandHandler
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $attendanceRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(MarkAttendanceCommand $command): AttendanceDTO
    {
        // 檢查權限
        if (!$this->permissionService->hasPermission('attendancemanagement.mark')) {
            throw new AuthorizationException('無權標記出勤記錄');
        }

        // 檢查是否已存在出勤記錄
        $existingAttendance = $this->attendanceRepository->findByStudentAndCourse(
            $command->studentId,
            $command->courseId,
            $command->attendanceDate
        );

        if ($existingAttendance) {
            throw new \InvalidArgumentException('該學生在此日期的出勤記錄已存在');
        }

        // 建立出勤記錄
        $attendance = new Attendance();
        $attendance->user_id = $command->studentId->value();
        $attendance->course_id = $command->courseId->value();
        $attendance->attendance_date = $command->attendanceDate;
        $attendance->status = $command->status;
        $attendance->check_in_time = $command->checkInTime;
        $attendance->check_out_time = $command->checkOutTime;
        $attendance->notes = $command->notes;
        $attendance->recorded_by = $command->recordedBy->value();

        // 儲存出勤記錄
        $this->attendanceRepository->save($attendance);

        // 發布領域事件
        $this->eventBus->dispatch(new \Modules\AttendanceManagement\Domain\Events\AttendanceMarked(
            new \Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId($attendance->id),
            $command->studentId,
            $command->courseId,
            $command->status,
            $command->recordedBy
        ));

        return AttendanceDTO::fromEntity($attendance);
    }
}
