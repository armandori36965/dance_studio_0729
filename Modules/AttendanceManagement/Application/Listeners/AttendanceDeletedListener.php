<?php

namespace Modules\AttendanceManagement\Application\Listeners;

use Modules\AttendanceManagement\Domain\Events\AttendanceDeleted;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

/**
 * 出勤刪除事件監聽器
 */
class AttendanceDeletedListener implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    /**
     * 處理事件
     */
    public function handle(AttendanceDeleted $event): void
    {
        // 記錄出勤刪除事件
        Log::info('出勤記錄已刪除', [
            'attendance_id' => $event->attendanceId->value(),
            'deleted_at' => now()->toISOString()
        ]);

        // 發送刪除通知
        $this->sendDeletionNotification($event);
    }

    /**
     * 發送刪除通知
     */
    private function sendDeletionNotification(AttendanceDeleted $event): void
    {
        $message = "出勤記錄已成功刪除";

        // 發送 SweetAlert2 通知
        $this->notificationService->warning(
            title: '出勤記錄已刪除',
            message: $message
        );
    }

    /**
     * 處理失敗的任務
     */
    public function failed(AttendanceDeleted $event, \Throwable $exception): void
    {
        Log::error('出勤刪除事件處理失敗', [
            'attendance_id' => $event->attendanceId->value(),
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
