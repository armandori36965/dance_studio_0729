<?php

namespace Modules\Shared\Infrastructure\Queue\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\Shared\Infrastructure\Services\NotificationService;

/**
 * 通知發送任務
 * 處理非同步通知發送
 */
class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;
    public $maxExceptions = 3;

    private array $notificationData;
    private NotificationService $notificationService;

    public function __construct(array $notificationData)
    {
        $this->notificationData = $notificationData;
        $this->notificationService = app(NotificationService::class);
    }

    /**
     * 執行任務
     */
    public function handle(): void
    {
        try {
            Log::info('開始發送通知', $this->notificationData);

            $type = $this->notificationData['type'] ?? 'email';
            
            switch ($type) {
                case 'email':
                    $this->sendEmail();
                    break;
                case 'sms':
                    $this->sendSms();
                    break;
                case 'push':
                    $this->sendPushNotification();
                    break;
                default:
                    throw new \Exception("不支援的通知類型：{$type}");
            }

            Log::info('通知發送完成', [
                'type' => $type,
                'recipient' => $this->notificationData['recipient'] ?? 'unknown'
            ]);

        } catch (\Exception $e) {
            Log::error('通知發送失敗', [
                'notification_data' => $this->notificationData,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * 發送 Email 通知
     */
    private function sendEmail(): void
    {
        $to = $this->notificationData['recipient'];
        $subject = $this->notificationData['subject'] ?? '系統通知';
        $content = $this->notificationData['content'] ?? '';
        $data = $this->notificationData['data'] ?? [];

        $result = $this->notificationService->sendEmail($to, $subject, $content, $data);

        if (!$result) {
            throw new \Exception('Email 發送失敗');
        }
    }

    /**
     * 發送簡訊通知
     */
    private function sendSms(): void
    {
        $to = $this->notificationData['recipient'];
        $message = $this->notificationData['message'] ?? '';

        // 這裡應該整合實際的簡訊服務
        // 例如：Twilio、阿里雲簡訊等
        
        Log::info('簡訊發送', [
            'to' => $to,
            'message' => $message
        ]);

        // 模擬發送失敗（測試重試機制）
        if (rand(1, 20) === 1) {
            throw new \Exception('簡訊發送失敗：服務暫時不可用');
        }
    }

    /**
     * 發送推播通知
     */
    private function sendPushNotification(): void
    {
        $token = $this->notificationData['token'] ?? '';
        $title = $this->notificationData['title'] ?? '系統通知';
        $body = $this->notificationData['body'] ?? '';
        $data = $this->notificationData['data'] ?? [];

        // 這裡應該整合實際的推播服務
        // 例如：Firebase Cloud Messaging、OneSignal 等
        
        Log::info('推播通知發送', [
            'token' => $token,
            'title' => $title,
            'body' => $body,
            'data' => $data
        ]);

        // 模擬發送失敗（測試重試機制）
        if (rand(1, 15) === 1) {
            throw new \Exception('推播通知發送失敗：設備離線');
        }
    }

    /**
     * 任務失敗處理
     */
    public function failed(\Throwable $exception): void
    {
        Log::critical('通知任務最終失敗', [
            'notification_data' => $this->notificationData,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);

        // 可以記錄到失敗通知表或發送管理員通知
    }

    /**
     * 計算重試延遲
     */
    public function retryAfter(): int
    {
        return $this->attempts() * 30; // 每次重試延遲 30 秒
    }
}
