<?php

namespace Modules\UserManagement\Application\Listeners;

use Modules\UserManagement\Domain\Events\UserCreated;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Modules\Shared\Infrastructure\Services\EmailService;
use Modules\Shared\Infrastructure\Services\LogService;

/**
 * 用戶創建事件監聽器
 * 處理用戶創建後的相關業務邏輯
 */
class UserCreatedListener
{
    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly EmailService $emailService,
        private readonly LogService $logService
    ) {}

    /**
     * 處理用戶創建事件
     */
    public function handle(UserCreated $event): void
    {
        // 記錄日誌
        $this->logService->info('用戶創建成功', [
            'user_id' => $event->getUserId()->toString(),
            'email' => $event->getEmail()->toString(),
            'name' => $event->getName(),
            'role_id' => $event->getRoleId()->toString()
        ]);

        // 發送歡迎郵件
        $this->sendWelcomeEmail($event);

        // 發送系統通知
        $this->sendSystemNotification($event);

        // 記錄審計日誌
        $this->logAuditTrail($event);
    }

    /**
     * 發送歡迎郵件
     */
    private function sendWelcomeEmail(UserCreated $event): void
    {
        try {
            $this->emailService->sendWelcomeEmail(
                $event->getEmail()->toString(),
                $event->getName(),
                $event->getRoleId()->getDisplayName()
            );
        } catch (\Exception $e) {
            $this->logService->error('發送歡迎郵件失敗', [
                'user_id' => $event->getUserId()->toString(),
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * 發送系統通知
     */
    private function sendSystemNotification(UserCreated $event): void
    {
        try {
            $this->notificationService->sendToAdmins(
                '新用戶註冊',
                "新用戶 {$event->getName()} ({$event->getEmail()->toString()}) 已註冊",
                'info'
            );
        } catch (\Exception $e) {
            $this->logService->error('發送系統通知失敗', [
                'user_id' => $event->getUserId()->toString(),
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * 記錄審計日誌
     */
    private function logAuditTrail(UserCreated $event): void
    {
        $this->logService->audit('用戶創建', [
            'user_id' => $event->getUserId()->toString(),
            'email' => $event->getEmail()->toString(),
            'name' => $event->getName(),
            'role_id' => $event->getRoleId()->toString(),
            'role_name' => $event->getRoleId()->getDisplayName(),
            'action' => 'create',
            'timestamp' => $event->getOccurredOn()->format('Y-m-d H:i:s')
        ]);
    }
}
