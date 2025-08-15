<?php

namespace Modules\AttendanceManagement\Application\CommandHandlers;

use Modules\AttendanceManagement\Application\Commands\UpdateAttendanceCommand;
use Modules\AttendanceManagement\Application\DTOs\AttendanceDTO;
use Modules\AttendanceManagement\Domain\Repositories\AttendanceRepositoryInterface;
use Modules\Shared\Application\CommandHandler;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Domain\Exceptions\AuthorizationException;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceStatus;
use Illuminate\Support\Facades\Auth;

/**
 * 更新出勤 Command Handler
 */
class UpdateAttendanceCommandHandler implements CommandHandler
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $attendanceRepository,
        private readonly PermissionService $permissionService,
        private readonly EventBus $eventBus
    ) {}

    public function handle(UpdateAttendanceCommand $command): AttendanceDTO
    {
        // 檢查權限
        if (!$this->permissionService->hasPermission('attendancemanagement.update')) {
            throw new AuthorizationException('無權更新出勤記錄');
        }

        // 查找出勤記錄
        $attendance = $this->attendanceRepository->findById($command->attendanceId);

        if (!$attendance) {
            throw new \InvalidArgumentException('出勤記錄不存在');
        }

        // 保存舊狀態用於事件
        $oldStatus = new AttendanceStatus($attendance->status);

        // 更新出勤記錄
        $attendance->status = $command->status;
        $attendance->check_in_time = $command->checkInTime;
        $attendance->check_out_time = $command->checkOutTime;
        $attendance->notes = $command->notes;

        // 儲存更新
        $this->attendanceRepository->save($attendance);

        // 發布領域事件
        $this->eventBus->dispatch(new \Modules\AttendanceManagement\Domain\Events\AttendanceUpdated(
            attendanceId: $command->attendanceId,
            oldStatus: $oldStatus,
            newStatus: new AttendanceStatus($command->status),
            checkInTime: $command->checkInTime,
            checkOutTime: $command->checkOutTime,
            notes: $command->notes,
            updatedBy: new \Modules\Shared\Domain\ValueObjects\UserId(Auth::id())
        ));

        return AttendanceDTO::fromEntity($attendance);
    }
}
