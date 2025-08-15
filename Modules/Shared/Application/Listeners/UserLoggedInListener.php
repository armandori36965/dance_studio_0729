<?php

namespace Modules\Shared\Application\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Modules\Shared\Infrastructure\Services\ErrorTracker;
use Modules\Shared\Infrastructure\Models\AuditLog;

/**
 * 用戶登入監聽器
 */
class UserLoggedInListener implements ShouldQueue
{
    public $queue = 'notifications';
    public $tries = 3;

    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly ErrorTracker $errorTracker
    ) {}

    /**
     * 處理登入事件
     */
    public function handle(Login $event): void
    {
        try {
            $user = $event->user;
            $request = request();

            // 記錄審計日誌
            $this->logUserLogin($user, $request);

            // 發送歡迎通知
            $this->sendWelcomeNotification($user);

            // 記錄登入統計
            $this->trackLoginStatistics($user);

        } catch (\Exception $e) {
            $this->errorTracker->logError($e, [
                'event' => 'user_login',
                'user_id' => $event->user->id ?? 'unknown'
            ]);
        }
    }

    /**
     * 記錄用戶登入
     */
    private function logUserLogin($user, $request): void
    {
        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'user.login',
            'resource_type' => 'User',
            'resource_id' => $user->id,
            'old_values' => null,
            'new_values' => json_encode([
                'login_at' => now()->toISOString(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'module' => 'Shared',
            'description' => "用戶 {$user->name} 登入系統",
            'metadata' => json_encode([
                'login_method' => 'password',
                'session_id' => session()->getId()
            ])
        ]);
    }

    /**
     * 發送歡迎通知
     */
    private function sendWelcomeNotification($user): void
    {
        $notification = $this->notificationService->success(
            "歡迎回來，{$user->name}！",
            '登入成功'
        );

        // 這裡可以整合到前端通知系統
        // 或者發送 Email 通知
        if ($user->email) {
            $this->notificationService->sendEmail(
                $user->email,
                '登入成功通知',
                "您好 {$user->name}，\n\n您已成功登入舞蹈工作室管理系統。\n\n登入時間：" . now()->format('Y-m-d H:i:s'),
                ['user_name' => $user->name]
            );
        }
    }

    /**
     * 記錄登入統計
     */
    private function trackLoginStatistics($user): void
    {
        // 更新用戶最後登入時間
        $user->update([
            'last_login_at' => now(),
            'login_count' => ($user->login_count ?? 0) + 1
        ]);

        // 記錄到快取統計
        $key = 'login_stats_' . date('Y-m-d');
        $stats = cache()->get($key, [
            'total_logins' => 0,
            'unique_users' => [],
            'hourly_logins' => []
        ]);

        $stats['total_logins']++;
        $stats['unique_users'][$user->id] = true;
        $stats['hourly_logins'][date('H')] = ($stats['hourly_logins'][date('H')] ?? 0) + 1;

        cache()->put($key, $stats, 86400); // 24 小時
    }

    /**
     * 處理失敗的任務
     */
    public function failed(Login $event, \Throwable $exception): void
    {
        $this->errorTracker->logError($exception, [
            'event' => 'user_login_failed',
            'user_id' => $event->user->id ?? 'unknown',
            'listener' => 'UserLoggedInListener'
        ]);
    }
}
