<?php

namespace Modules\AttendanceManagement\Application\CommandHandlers;

use Modules\AttendanceManagement\Application\Commands\BatchMarkAttendanceCommand;
use Modules\AttendanceManagement\Application\DTOs\AttendanceDTO;
use Modules\AttendanceManagement\Domain\Entities\Attendance;
use Modules\AttendanceManagement\Domain\Repositories\AttendanceRepositoryInterface;
use Modules\Shared\Application\CommandHandler;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\AuthorizationException;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 批次標記出勤 Command Handler
 */
class BatchMarkAttendanceCommandHandler implements CommandHandler
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $attendanceRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(BatchMarkAttendanceCommand $command): array
    {
        // 檢查權限
        if (!$this->permissionService->hasPermission('attendancemanagement.batch_mark')) {
            throw new AuthorizationException('無權批次標記出勤記錄');
        }

        $results = [];

        foreach ($command->studentAttendances as $studentId => $status) {
            try {
                // 檢查是否已存在出勤記錄
                $existingAttendance = $this->attendanceRepository->findByStudentAndCourse(
                    new UserId($studentId),
                    $command->courseId,
                    $command->attendanceDate
                );

                if ($existingAttendance) {
                    // 更新現有記錄
                    $existingAttendance->status = $status;
                    $this->attendanceRepository->save($existingAttendance);
                    $results[] = AttendanceDTO::fromEntity($existingAttendance);
                } else {
                    // 建立新記錄
                    $attendance = new Attendance();
                    $attendance->user_id = $studentId;
                    $attendance->course_id = $command->courseId->value();
                    $attendance->attendance_date = $command->attendanceDate;
                    $attendance->status = $status;
                    $attendance->recorded_by = $command->recordedBy->value();

                    $this->attendanceRepository->save($attendance);
                    $results[] = AttendanceDTO::fromEntity($attendance);
                }
            } catch (\Exception $e) {
                // 記錄錯誤但繼續處理其他學生
                $results[] = [
                    'student_id' => $studentId,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }
}
