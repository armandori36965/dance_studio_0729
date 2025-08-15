<?php

namespace Modules\Shared\Infrastructure\Queue\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Modules\Shared\Infrastructure\Services\NotificationService;

/**
 * 付款處理任務
 * 處理非同步付款操作
 */
class ProcessPaymentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 300;
    public $maxExceptions = 3;

    private array $paymentData;
    private NotificationService $notificationService;

    public function __construct(array $paymentData)
    {
        $this->paymentData = $paymentData;
        $this->notificationService = app(NotificationService::class);
    }

    /**
     * 執行任務
     */
    public function handle(): void
    {
        try {
            Log::info('開始處理付款任務', $this->paymentData);

            // 模擬付款處理邏輯
            $this->processPayment();

            // 發送成功通知
            $this->sendSuccessNotification();

            Log::info('付款任務處理完成', [
                'payment_id' => $this->paymentData['payment_id'] ?? 'unknown'
            ]);

        } catch (\Exception $e) {
            Log::error('付款任務處理失敗', [
                'payment_data' => $this->paymentData,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // 發送失敗通知
            $this->sendFailureNotification($e->getMessage());

            throw $e;
        }
    }

    /**
     * 處理付款
     */
    private function processPayment(): void
    {
        // 這裡應該實現實際的付款處理邏輯
        // 例如：調用第三方支付 API
        
        // 模擬處理時間
        sleep(2);

        // 模擬隨機失敗（測試重試機制）
        if (rand(1, 10) === 1) {
            throw new \Exception('付款處理失敗：網路超時');
        }
    }

    /**
     * 發送成功通知
     */
    private function sendSuccessNotification(): void
    {
        $notification = $this->notificationService->success(
            '付款處理成功',
            '付款通知'
        );

        // 這裡可以發送 Email 或簡訊通知
        Log::info('付款成功通知已發送', $notification);
    }

    /**
     * 發送失敗通知
     */
    private function sendFailureNotification(string $error): void
    {
        $notification = $this->notificationService->error(
            "付款處理失敗：{$error}",
            '付款錯誤'
        );

        // 這裡可以發送 Email 或簡訊通知
        Log::error('付款失敗通知已發送', $notification);
    }

    /**
     * 任務失敗處理
     */
    public function failed(\Throwable $exception): void
    {
        Log::critical('付款任務最終失敗', [
            'payment_data' => $this->paymentData,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);

        // 發送最終失敗通知
        $this->sendFailureNotification($exception->getMessage());
    }

    /**
     * 計算重試延遲
     */
    public function retryAfter(): int
    {
        return $this->attempts() * 60; // 每次重試延遲 1 分鐘
    }
}
