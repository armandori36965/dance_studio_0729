<?php

namespace Modules\AttendanceManagement\Application\Listeners;

use Modules\AttendanceManagement\Domain\Events\AttendanceUpdated;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

/**
 * 出勤更新事件監聽器
 */
class AttendanceUpdatedListener implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    /**
     * 處理事件
     */
    public function handle(AttendanceUpdated $event): void
    {
        // 記錄出勤更新事件
        Log::info('出勤記錄已更新', [
            'attendance_id' => $event->getAttendanceId()->value(),
            'old_status' => $event->getOldStatus()->value(),
            'new_status' => $event->getNewStatus()->value(),
            'updated_by' => $event->getUpdatedBy()->value(),
        ]);

        // 如果狀態有改變，發送通知
        if ($event->hasStatusChanged()) {
            $this->sendStatusChangeNotification($event);
        }
    }

    /**
     * 發送狀態改變通知
     */
    private function sendStatusChangeNotification(AttendanceUpdated $event): void
    {
        $oldStatusText = $event->getOldStatus()->getText();
        $newStatusText = $event->getNewStatus()->getText();

        $message = "出勤狀態已從「{$oldStatusText}」更新為「{$newStatusText}」";

        // 發送 SweetAlert2 通知
        $this->notificationService->info(
            title: '出勤狀態已更新',
            message: $message
        );
    }

    /**
     * 處理失敗的任務
     */
    public function failed(AttendanceUpdated $event, \Throwable $exception): void
    {
        Log::error('出勤更新事件處理失敗', [
            'attendance_id' => $event->getAttendanceId()->value(),
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
