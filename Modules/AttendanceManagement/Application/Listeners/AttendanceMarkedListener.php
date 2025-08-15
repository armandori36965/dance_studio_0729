<?php

namespace Modules\AttendanceManagement\Application\Listeners;

use Modules\AttendanceManagement\Domain\Events\AttendanceMarked;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

/**
 * 出勤標記事件監聽器
 */
class AttendanceMarkedListener implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    /**
     * 處理事件
     */
    public function handle(AttendanceMarked $event): void
    {
        // 記錄出勤標記事件
        Log::info('出勤記錄已標記', [
            'attendance_id' => $event->getAttendanceId()->value(),
            'student_id' => $event->getStudentId()->value(),
            'course_id' => $event->getCourseId()->value(),
            'status' => $event->getStatus(),
            'recorded_by' => $event->getRecordedBy()->value(),
        ]);

        // 根據出勤狀態發送通知
        $this->sendNotification($event);
    }

    /**
     * 發送通知
     */
    private function sendNotification(AttendanceMarked $event): void
    {
        $statusText = match($event->getStatus()) {
            'present' => '出席',
            'absent' => '缺席',
            'late' => '遲到',
            'excused' => '請假',
            default => '未知'
        };

        $message = "學生出勤狀態已更新為：{$statusText}";

        // 發送 SweetAlert2 通知
        $this->notificationService->success(
            title: '出勤記錄已更新',
            message: $message
        );
    }

    /**
     * 處理失敗的任務
     */
    public function failed(AttendanceMarked $event, \Throwable $exception): void
    {
        Log::error('出勤標記事件處理失敗', [
            'attendance_id' => $event->getAttendanceId()->value(),
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
