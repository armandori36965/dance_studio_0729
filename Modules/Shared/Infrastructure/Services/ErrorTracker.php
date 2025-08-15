<?php

namespace Modules\Shared\Infrastructure\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Modules\Shared\Domain\Exceptions\DomainException;

/**
 * 錯誤追蹤服務
 * 用於監控和記錄系統錯誤
 */
class ErrorTracker
{
    /**
     * 記錄錯誤
     */
    public function logError(\Throwable $exception, array $context = []): void
    {
        $errorData = [
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'context' => $context,
            'timestamp' => now()->toISOString(),
            'user_id' => Auth::check() ? Auth::id() : null,
            'request_url' => request()->fullUrl(),
            'request_method' => request()->method(),
            'user_agent' => request()->userAgent(),
        ];

        // 記錄到日誌
        Log::error('系統錯誤', $errorData);

        // 儲存到快取（用於監控）
        $this->storeErrorForMonitoring($errorData);

        // 如果是嚴重錯誤，發送通知
        if ($this->isCriticalError($exception)) {
            $this->sendCriticalErrorNotification($errorData);
        }
    }

    /**
     * 記錄領域異常
     */
    public function logDomainException(DomainException $exception, array $context = []): void
    {
        $errorData = [
            'type' => 'domain_exception',
            'message' => $exception->getMessage(),
            'error_code' => $exception->getErrorCode(),
            'details' => $exception->getDetails(),
            'context' => $context,
            'timestamp' => now()->toISOString(),
            'user_id' => Auth::check() ? Auth::id() : null,
        ];

        Log::warning('領域異常', $errorData);
        $this->storeErrorForMonitoring($errorData);
    }

    /**
     * 記錄權限錯誤
     */
    public function logPermissionError(string $permission, array $context = []): void
    {
        $errorData = [
            'type' => 'permission_error',
            'permission' => $permission,
            'context' => $context,
            'timestamp' => now()->toISOString(),
            'user_id' => Auth::check() ? Auth::id() : null,
            'request_url' => request()->fullUrl(),
        ];

        Log::warning('權限錯誤', $errorData);
        $this->storeErrorForMonitoring($errorData);
    }

    /**
     * 記錄效能問題
     */
    public function logPerformanceIssue(string $operation, float $duration, array $context = []): void
    {
        $errorData = [
            'type' => 'performance_issue',
            'operation' => $operation,
            'duration' => $duration,
            'context' => $context,
            'timestamp' => now()->toISOString(),
        ];

        if ($duration > 5.0) { // 超過 5 秒
            Log::warning('效能問題', $errorData);
            $this->storeErrorForMonitoring($errorData);
        }
    }

    /**
     * 儲存錯誤用於監控
     */
    private function storeErrorForMonitoring(array $errorData): void
    {
        $key = 'error_tracking_' . date('Y-m-d');
        $errors = Cache::get($key, []);
        $errors[] = $errorData;
        
        // 只保留最近 100 個錯誤
        if (count($errors) > 100) {
            $errors = array_slice($errors, -100);
        }
        
        Cache::put($key, $errors, 86400); // 24 小時
    }

    /**
     * 檢查是否為嚴重錯誤
     */
    private function isCriticalError(\Throwable $exception): bool
    {
        $criticalErrors = [
            'Database connection failed',
            'Redis connection failed',
            'Queue connection failed',
            'Storage connection failed',
        ];

        foreach ($criticalErrors as $criticalError) {
            if (str_contains($exception->getMessage(), $criticalError)) {
                return true;
            }
        }

        return false;
    }

    /**
     * 發送嚴重錯誤通知
     */
    private function sendCriticalErrorNotification(array $errorData): void
    {
        // 這裡可以整合到通知系統
        Log::critical('嚴重錯誤通知', $errorData);
    }

    /**
     * 獲取今日錯誤統計
     */
    public function getTodayErrorStats(): array
    {
        $key = 'error_tracking_' . date('Y-m-d');
        $errors = Cache::get($key, []);

        $stats = [
            'total_errors' => count($errors),
            'domain_exceptions' => 0,
            'permission_errors' => 0,
            'performance_issues' => 0,
            'critical_errors' => 0,
        ];

        foreach ($errors as $error) {
            switch ($error['type'] ?? 'general') {
                case 'domain_exception':
                    $stats['domain_exceptions']++;
                    break;
                case 'permission_error':
                    $stats['permission_errors']++;
                    break;
                case 'performance_issue':
                    $stats['performance_issues']++;
                    break;
                default:
                    if (isset($error['critical']) && $error['critical']) {
                        $stats['critical_errors']++;
                    }
                    break;
            }
        }

        return $stats;
    }

    /**
     * 獲取錯誤趨勢
     */
    public function getErrorTrends(int $days = 7): array
    {
        $trends = [];
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $key = 'error_tracking_' . $date;
            $errors = Cache::get($key, []);
            
            $trends[$date] = count($errors);
        }
        
        return $trends;
    }

    /**
     * 清除舊的錯誤記錄
     */
    public function clearOldErrorRecords(int $days = 30): void
    {
        for ($i = $days; $i < 365; $i++) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $key = 'error_tracking_' . $date;
            Cache::forget($key);
        }
    }
}
