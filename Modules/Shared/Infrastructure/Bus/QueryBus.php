<?php

namespace Modules\Shared\Infrastructure\Bus;

/**
 * QueryBus 介面
 * 用於分派 Query 到對應的 Handler
 */
interface QueryBus
{
    /**
     * 註冊查詢處理器
     *
     * @param string $queryClass
     * @param string $handlerClass
     */
    public function register(string $queryClass, string $handlerClass): void;

    /**
     * 分派 Query
     *
     * @param object $query
     * @return mixed
     */
    public function dispatch(object $query): mixed;
}
