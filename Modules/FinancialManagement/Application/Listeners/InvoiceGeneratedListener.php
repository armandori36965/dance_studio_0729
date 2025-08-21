<?php

namespace Modules\FinancialManagement\Application\Listeners;

use Modules\FinancialManagement\Domain\Events\InvoiceGenerated;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Illuminate\Support\Facades\Log;

/**
 * 發票生成事件監聽器
 * 處理發票生成完成後的業務邏輯
 */
class InvoiceGeneratedListener
{
    public function __construct(
        private readonly EventBus $eventBus,
        private readonly NotificationService $notificationService
    ) {}

    /**
     * 處理發票生成事件
     */
    public function handle(InvoiceGenerated $event): void
    {
        // 記錄日誌
        Log::info('發票生成完成', [
            'invoice_id' => $event->getInvoiceId(),
            'amount' => $event->getAmount(),
            'student_id' => $event->getStudentId(),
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
    private function updateCache(InvoiceGenerated $event): void
    {
        // 清除相關快取
        cache()->forget('user_invoices_' . $event->getStudentId());
        cache()->forget('invoice_statistics');
    }

    /**
     * 觸發相關事件
     */
    private function triggerRelatedEvents(InvoiceGenerated $event): void
    {
        // 這裡可以觸發其他相關事件，如發送通知等
        // $this->eventBus->dispatch(new InvoiceNotificationEvent($event->getInvoiceId()));
    }
}


