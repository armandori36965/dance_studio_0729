<?php

namespace Modules\Shared\Infrastructure\Queue;

use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * 佇列服務
 * 提供佇列操作的基本方法
 */
class QueueService
{
    private string $connection;

    public function __construct(string $connection = 'default')
    {
        $this->connection = $connection;
    }

    /**
     * 推送任務到佇列
     */
    public function push($job, string $queue = 'default'): bool
    {
        try {
            Queue::connection($this->connection)->push($job, [], $queue);
            return true;
        } catch (\Exception $e) {
            Log::error('佇列推送失敗', [
                'job' => get_class($job),
                'queue' => $queue,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * 延遲推送任務到佇列
     */
    public function later(int $delay, $job, string $queue = 'default'): bool
    {
        try {
            Queue::connection($this->connection)->later($delay, $job, [], $queue);
            return true;
        } catch (\Exception $e) {
            Log::error('佇列延遲推送失敗', [
                'job' => get_class($job),
                'queue' => $queue,
                'delay' => $delay,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * 獲取佇列大小
     */
    public function size(string $queue = 'default'): int
    {
        try {
            return Queue::connection($this->connection)->size($queue);
        } catch (\Exception $e) {
            Log::error('獲取佇列大小失敗', [
                'queue' => $queue,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * 清除佇列
     */
    public function clear(string $queue = 'default'): bool
    {
        try {
            // 清除 jobs 表中的佇列任務
            DB::table('jobs')->where('queue', $queue)->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('清除佇列失敗', [
                'queue' => $queue,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * 獲取失敗的任務
     */
    public function getFailedJobs(): array
    {
        try {
            return DB::table('failed_jobs')->get()->toArray();
        } catch (\Exception $e) {
            Log::error('獲取失敗任務失敗', [
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * 重試失敗的任務
     */
    public function retryFailedJob(int $id): bool
    {
        try {
            // 這裡需要實作重試邏輯，暫時返回 true
            Log::info('重試失敗任務', ['id' => $id]);
            return true;
        } catch (\Exception $e) {
            Log::error('重試失敗任務失敗', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * 刪除失敗的任務
     */
    public function forgetFailedJob(int $id): bool
    {
        try {
            DB::table('failed_jobs')->where('id', $id)->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('刪除失敗任務失敗', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * 清空所有失敗的任務
     */
    public function flushFailedJobs(): bool
    {
        try {
            DB::table('failed_jobs')->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('清空失敗任務失敗', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * 獲取佇列統計資訊
     */
    public function getQueueStats(): array
    {
        $queues = ['default', 'high', 'low'];
        $stats = [];

        foreach ($queues as $queue) {
            $stats[$queue] = [
                'size' => $this->size($queue),
                'status' => $this->getQueueStatus($queue)
            ];
        }

        return $stats;
    }

    /**
     * 獲取佇列狀態
     */
    private function getQueueStatus(string $queue): string
    {
        $size = $this->size($queue);
        
        if ($size === 0) {
            return 'empty';
        } elseif ($size < 10) {
            return 'normal';
        } elseif ($size < 50) {
            return 'busy';
        } else {
            return 'overloaded';
        }
    }

    /**
     * 設置佇列連接
     */
    public function setConnection(string $connection): void
    {
        $this->connection = $connection;
    }

    /**
     * 獲取當前佇列連接
     */
    public function getConnection(): string
    {
        return $this->connection;
    }
}
