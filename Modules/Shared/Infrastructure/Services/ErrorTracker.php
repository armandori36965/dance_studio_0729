<?php

namespace Modules\Shared\Infrastructure\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * 錯誤追蹤服務
 * 提供錯誤記錄和活動追蹤功能
 */
class ErrorTracker
{
    /**
     * 記錄錯誤
     */
    public function logError(string $type, string $message, ?int $userId = null, array $context = []): void
    {
        $logData = [
            'type' => $type,
            'message' => $message,
            'user_id' => $userId,
            'context' => $context,
            'timestamp' => now()->toISOString(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ];

        Log::error("Error: {$type}", $logData);

        // 可以選擇儲存到資料庫
        $this->saveToDatabase('error', $logData);
    }

    /**
     * 記錄活動
     */
    public function logActivity(string $type, string $message, ?int $userId = null, array $context = []): void
    {
        $logData = [
            'type' => $type,
            'message' => $message,
            'user_id' => $userId,
            'context' => $context,
            'timestamp' => now()->toISOString(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ];

        Log::info("Activity: {$type}", $logData);

        // 可以選擇儲存到資料庫
        $this->saveToDatabase('activity', $logData);
    }

    /**
     * 記錄警告
     */
    public function logWarning(string $type, string $message, ?int $userId = null, array $context = []): void
    {
        $logData = [
            'type' => $type,
            'message' => $message,
            'user_id' => $userId,
            'context' => $context,
            'timestamp' => now()->toISOString(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ];

        Log::warning("Warning: {$type}", $logData);

        // 可以選擇儲存到資料庫
        $this->saveToDatabase('warning', $logData);
    }

    /**
     * 儲存到資料庫
     */
    private function saveToDatabase(string $level, array $data): void
    {
        try {
            DB::table('audit_logs')->insert([
                'level' => $level,
                'type' => $data['type'],
                'message' => $data['message'],
                'user_id' => $data['user_id'],
                'context' => json_encode($data['context']),
                'ip_address' => $data['ip'],
                'user_agent' => $data['user_agent'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to save audit log to database', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
        }
    }
}
