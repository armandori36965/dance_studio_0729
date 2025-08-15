<?php

namespace Modules\Shared\Infrastructure\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Shared\Domain\Exceptions\DomainException;

/**
 * 交易服務
 * 提供資料庫交易管理，確保資料一致性
 */
class TransactionService
{
    /**
     * 執行交易
     */
    public function transaction(callable $callback, int $attempts = 1)
    {
        return DB::transaction($callback, $attempts);
    }

    /**
     * 執行交易並處理異常
     */
    public function safeTransaction(callable $callback, callable $onError = null, int $attempts = 1)
    {
        try {
            return $this->transaction($callback, $attempts);
        } catch (\Exception $e) {
            Log::error('交易執行失敗', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($onError) {
                return $onError($e);
            }

            throw new DomainException(
                '交易執行失敗：' . $e->getMessage(),
                'TRANSACTION_FAILED',
                ['original_error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 執行多個交易
     */
    public function multipleTransactions(array $callbacks): array
    {
        $results = [];

        foreach ($callbacks as $key => $callback) {
            $results[$key] = $this->transaction($callback);
        }

        return $results;
    }

    /**
     * 執行條件交易
     */
    public function conditionalTransaction(callable $condition, callable $callback, callable $elseCallback = null)
    {
        if ($condition()) {
            return $this->transaction($callback);
        } elseif ($elseCallback) {
            return $elseCallback();
        }

        return null;
    }

    /**
     * 執行回滾交易
     */
    public function rollbackTransaction(callable $callback, callable $rollbackCallback)
    {
        try {
            return $this->transaction($callback);
        } catch (\Exception $e) {
            // 執行回滾邏輯
            $rollbackCallback($e);
            throw $e;
        }
    }

    /**
     * 檢查交易狀態
     */
    public function isInTransaction(): bool
    {
        return DB::transactionLevel() > 0;
    }

    /**
     * 獲取當前交易等級
     */
    public function getTransactionLevel(): int
    {
        return DB::transactionLevel();
    }

    /**
     * 執行讀取交易
     */
    public function readTransaction(callable $callback)
    {
        return DB::transaction(function () use ($callback) {
            // 設置讀取模式
            DB::statement('SET TRANSACTION READ ONLY');
            return $callback();
        });
    }

    /**
     * 執行寫入交易
     */
    public function writeTransaction(callable $callback)
    {
        return DB::transaction(function () use ($callback) {
            // 設置寫入模式
            DB::statement('SET TRANSACTION READ WRITE');
            return $callback();
        });
    }

    /**
     * 執行隔離交易
     */
    public function isolatedTransaction(callable $callback, string $isolationLevel = 'READ COMMITTED')
    {
        return DB::transaction(function () use ($callback, $isolationLevel) {
            // 設置隔離等級
            DB::statement("SET TRANSACTION ISOLATION LEVEL {$isolationLevel}");
            return $callback();
        });
    }

    /**
     * 執行批次交易
     */
    public function batchTransaction(array $operations, int $batchSize = 100): array
    {
        $results = [];
        $batches = array_chunk($operations, $batchSize);

        foreach ($batches as $batch) {
            $batchResults = $this->transaction(function () use ($batch) {
                $results = [];
                foreach ($batch as $operation) {
                    $results[] = $operation();
                }
                return $results;
            });

            $results = array_merge($results, $batchResults);
        }

        return $results;
    }

    /**
     * 執行重試交易
     */
    public function retryTransaction(callable $callback, int $maxAttempts = 3, int $delay = 1000)
    {
        $attempts = 0;
        $lastException = null;

        while ($attempts < $maxAttempts) {
            try {
                return $this->transaction($callback);
            } catch (\Exception $e) {
                $lastException = $e;
                $attempts++;

                if ($attempts < $maxAttempts) {
                    Log::warning('交易重試', [
                        'attempt' => $attempts,
                        'max_attempts' => $maxAttempts,
                        'error' => $e->getMessage()
                    ]);

                    usleep($delay * 1000); // 轉換為微秒
                }
            }
        }

        throw new DomainException(
            '交易重試失敗，已達最大重試次數',
            'TRANSACTION_RETRY_FAILED',
            ['max_attempts' => $maxAttempts, 'last_error' => $lastException->getMessage()],
            500
        );
    }

    /**
     * 執行分散式交易（模擬）
     */
    public function distributedTransaction(array $callbacks): array
    {
        // 這裡應該實現真正的分散式交易
        // 例如：使用 Saga 模式或兩階段提交
        
        $results = [];
        $compensations = [];

        try {
            foreach ($callbacks as $key => $callback) {
                $result = $this->transaction($callback['execute']);
                $results[$key] = $result;
                
                // 記錄補償操作
                if (isset($callback['compensate'])) {
                    $compensations[$key] = $callback['compensate'];
                }
            }

            return $results;

        } catch (\Exception $e) {
            // 執行補償操作
            $this->executeCompensations($compensations, $results);
            throw $e;
        }
    }

    /**
     * 執行補償操作
     */
    private function executeCompensations(array $compensations, array $results): void
    {
        foreach ($compensations as $key => $compensate) {
            try {
                $compensate($results[$key] ?? null);
            } catch (\Exception $e) {
                Log::error('補償操作失敗', [
                    'key' => $key,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    /**
     * 獲取交易統計
     */
    public function getTransactionStats(): array
    {
        return [
            'in_transaction' => $this->isInTransaction(),
            'transaction_level' => $this->getTransactionLevel(),
            'connection' => config('database.default'),
        ];
    }
}
