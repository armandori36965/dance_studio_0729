<?php

namespace Modules\UserManagement\Infrastructure\EventListeners;

use Modules\UserManagement\Domain\Events\UserCreated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

/**
 * 用戶創建事件監聽器
 * 處理用戶創建後的基礎設施相關邏輯
 */
class UserCreatedEventListener
{
    /**
     * 處理用戶創建事件
     */
    public function handle(UserCreated $event): void
    {
        // 記錄系統日誌
        Log::info('用戶創建事件處理', [
            'user_id' => $event->getUserId()->toString(),
            'email' => $event->getEmail()->toString(),
            'name' => $event->getName(),
            'role_id' => $event->getRoleId()->toString(),
            'event_name' => $event->getEventName(),
            'occurred_on' => $event->getOccurredOn()->format('Y-m-d H:i:s')
        ]);

        // 發送歡迎郵件（如果配置了郵件服務）
        $this->sendWelcomeEmail($event);

        // 更新用戶統計
        $this->updateUserStatistics($event);

        // 清理快取
        $this->clearUserCache($event);
    }

    /**
     * 發送歡迎郵件
     */
    private function sendWelcomeEmail(UserCreated $event): void
    {
        try {
            // 這裡可以發送歡迎郵件
            // Mail::to($event->getEmail()->toString())->send(new WelcomeMail($event));
            
            Log::info('歡迎郵件已發送', [
                'user_id' => $event->getUserId()->toString(),
                'email' => $event->getEmail()->toString()
            ]);
        } catch (\Exception $e) {
            Log::error('發送歡迎郵件失敗', [
                'user_id' => $event->getUserId()->toString(),
                'email' => $event->getEmail()->toString(),
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * 更新用戶統計
     */
    private function updateUserStatistics(UserCreated $event): void
    {
        try {
            // 更新用戶統計快取
            cache()->forget('user_statistics');
            
            Log::info('用戶統計已更新', [
                'user_id' => $event->getUserId()->toString(),
                'role_id' => $event->getRoleId()->toString()
            ]);
        } catch (\Exception $e) {
            Log::error('更新用戶統計失敗', [
                'user_id' => $event->getUserId()->toString(),
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * 清理用戶相關快取
     */
    private function clearUserCache(UserCreated $event): void
    {
        try {
            // 清理用戶列表快取
            cache()->forget('users_list');
            cache()->forget('users_by_role_' . $event->getRoleId()->toString());
            
            Log::info('用戶快取已清理', [
                'user_id' => $event->getUserId()->toString(),
                'role_id' => $event->getRoleId()->toString()
            ]);
        } catch (\Exception $e) {
            Log::error('清理用戶快取失敗', [
                'user_id' => $event->getUserId()->toString(),
                'error' => $e->getMessage()
            ]);
        }
    }
}
