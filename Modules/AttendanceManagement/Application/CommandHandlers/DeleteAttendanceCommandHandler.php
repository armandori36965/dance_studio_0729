<?php

namespace Modules\AttendanceManagement\Application\CommandHandlers;

use Modules\AttendanceManagement\Application\Commands\DeleteAttendanceCommand;
use Modules\AttendanceManagement\Domain\Repositories\AttendanceRepositoryInterface;
use Modules\Shared\Application\CommandHandler;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\AuthorizationException;

/**
 * 刪除出勤記錄 Command Handler
 */
class DeleteAttendanceCommandHandler implements CommandHandler
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $attendanceRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(DeleteAttendanceCommand $command): void
    {
        // 檢查權限
        if (!$this->permissionService->hasPermission('attendancemanagement.delete')) {
            throw new AuthorizationException('無權刪除出勤記錄');
        }

        // 查找出勤記錄
        $attendance = $this->attendanceRepository->findById($command->attendanceId);
        
        if (!$attendance) {
            throw new \InvalidArgumentException('出勤記錄不存在');
        }

        // 刪除出勤記錄
        $this->attendanceRepository->delete($attendance);

        // 發布領域事件
        $this->eventBus->dispatch(new \Modules\AttendanceManagement\Domain\Events\AttendanceDeleted(
            $command->attendanceId
        ));
    }
}
