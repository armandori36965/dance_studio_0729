<?php

namespace Modules\Shared\Application\Listeners;

use Illuminate\Auth\Events\Login;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Modules\Shared\Infrastructure\Services\ErrorTracker;

/**
 * 用戶登入事件監聽器
 */
class UserLoggedInListener
{
    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly ErrorTracker $errorTracker
    ) {}

    /**
     * 處理用戶登入事件
     */
    public function handle(Login $event): void
    {
        try {
            $user = $event->user;

            // 記錄登入活動
            $this->errorTracker->logActivity(
                'user_login',
                "用戶 {$user->name} 已登入系統",
                $user->id
            );

            // 發送歡迎通知
            $this->notificationService->success(
                "歡迎回來，{$user->name}！",
                '登入成功'
            );

        } catch (\Exception $e) {
            // 記錄錯誤但不中斷登入流程
            $this->errorTracker->logError(
                'user_login_listener_error',
                $e->getMessage(),
                $event->user->id ?? null
            );
        }
    }
}
