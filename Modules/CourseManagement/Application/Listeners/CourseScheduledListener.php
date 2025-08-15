<?php

namespace Modules\CourseManagement\Application\Listeners;

use Modules\CourseManagement\Domain\Events\CourseScheduled;
use Illuminate\Support\Facades\Log;

/**
 * 課程排課事件監聽器
 */
class CourseScheduledListener
{
    /**
     * 處理課程排課事件
     */
    public function handle(CourseScheduled $event): void
    {
        // 記錄日誌
        Log::info('課程排課完成', [
            'course_id' => $event->getCourseId()->toString(),
            'schedule' => $event->getSchedule()->toArray(),
            'occurred_on' => $event->getOccurredOn()->format('Y-m-d H:i:s')
        ]);

        // 這裡可以添加其他業務邏輯，如發送通知、更新快取等
    }
}
