<?php

namespace Modules\CampusManagement\Application\Listeners;

use Modules\CampusManagement\Domain\Events\CampusCreated;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Illuminate\Support\Facades\Log;

/**
 * 校區創建事件監聽器
 * 處理校區創建完成後的業務邏輯
 */
class CampusCreatedListener
{
    public function __construct(
        private readonly EventBus $eventBus,
        private readonly NotificationService $notificationService
    ) {}

    /**
     * 處理校區創建事件
     */
    public function handle(CampusCreated $event): void
    {
        // 記錄日誌
        Log::info('校區創建完成', [
            'campus_id' => $event->campusId->value(),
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
    private function updateCache(CampusCreated $event): void
    {
        // 清除相關快取
        cache()->forget('campuses_list');
        cache()->forget('active_campuses');
    }

    /**
     * 觸發相關事件
     */
    private function triggerRelatedEvents(CampusCreated $event): void
    {
        // 這裡可以觸發其他相關事件，如更新統計資料等
        // $this->eventBus->dispatch(new CampusStatisticsUpdatedEvent());
    }
}
