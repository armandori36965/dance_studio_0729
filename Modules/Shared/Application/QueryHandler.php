<?php

namespace Modules\Shared\Application;

use Modules\Shared\Application\Query;

/**
 * 查詢處理器基類
 * 所有查詢處理器都應該繼承此類
 */
abstract class QueryHandler
{
    /**
     * 處理查詢
     */
    abstract public function handle(Query $query): mixed;
    
    /**
     * 驗證查詢
     */
    protected function validateQuery(Query $query): bool
    {
        // 子類可以重寫此方法進行額外驗證
        return true;
    }
    
    /**
     * 執行查詢前的準備工作
     */
    protected function beforeHandle(Query $query): void
    {
        // 子類可以重寫此方法進行準備工作
    }
    
    /**
     * 執行查詢後的清理工作
     */
    protected function afterHandle(Query $query, mixed $result): void
    {
        // 子類可以重寫此方法進行清理工作
    }
}
