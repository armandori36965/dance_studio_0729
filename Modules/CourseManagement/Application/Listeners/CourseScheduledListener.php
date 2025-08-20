<?php

namespace Modules\CourseManagement\Application\Listeners;

use Modules\CourseManagement\Domain\Events\CourseScheduled;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Illuminate\Support\Facades\Log;

/**
 * 課程排課事件監聽器
 * 處理課程排課完成後的業務邏輯
 */
class CourseScheduledListener
{
    public function __construct(
        private readonly EventBus $eventBus,
        private readonly NotificationService $notificationService
    ) {}

    /**
     * 處理課程排課事件
     */
    public function handle(CourseScheduled $event): void
    {
        // 記錄日誌
        Log::info('課程排課完成', [
            'course_id' => $event->getCourseId()->toString(),
            'schedule' => $event->getSchedule()->toArray(),
            'occurred_on' => now()->format('Y-m-d H:i:s')
        ]);

        // 更新快取
        $this->updateCache($event);

        // 觸發其他相關事件
        $this->triggerRelatedEvents($event);
    }

    /**
     * 更新快取
     */
    private function updateCache(CourseScheduled $event): void
    {
        // 清除相關快取
        cache()->forget("course_schedule_{$event->getCourseId()->toString()}");
    }

    /**
     * 觸發相關事件
     */
    private function triggerRelatedEvents(CourseScheduled $event): void
    {
        // 這裡可以觸發其他相關事件，如更新統計資料等
        // $this->eventBus->dispatch(new CourseScheduleUpdatedEvent($event->getCourseId()));
    }
}
