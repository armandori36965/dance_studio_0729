<?php

namespace Modules\Shared\Application;

/**
 * 查詢匯流排介面
 * 用於分派查詢到對應的處理器
 */
interface QueryBus
{
    /**
     * 分派查詢
     */
    public function handle(Query $query): mixed;
    

    
    /**
     * 註冊查詢處理器
     */
    public function register(string $queryClass, string $handlerClass): void;
}
