<?php

namespace Modules\FinancialManagement\Application\Listeners;

use Modules\FinancialManagement\Domain\Events\PaymentProcessed;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Illuminate\Support\Facades\Log;

/**
 * 付款處理事件監聽器
 * 處理付款完成後的業務邏輯
 */
class PaymentProcessedListener
{
    public function __construct(
        private readonly EventBus $eventBus,
        private readonly NotificationService $notificationService
    ) {}

    /**
     * 處理付款處理事件
     */
    public function handle(PaymentProcessed $event): void
    {
        // 記錄日誌
        Log::info('付款處理完成', [
            'payment_id' => $event->getPaymentId(),
            'amount' => $event->getAmount(),
            'status' => $event->getStatus(),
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
    private function updateCache(PaymentProcessed $event): void
    {
        // 清除相關快取
        cache()->forget('user_payments_' . $event->getStudentId());
        cache()->forget('payment_statistics');
    }

    /**
     * 觸發相關事件
     */
    private function triggerRelatedEvents(PaymentProcessed $event): void
    {
        // 這裡可以觸發其他相關事件，如更新統計資料等
        // $this->eventBus->dispatch(new PaymentStatisticsUpdatedEvent());
    }
}
