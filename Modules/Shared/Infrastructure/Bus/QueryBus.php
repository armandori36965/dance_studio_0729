<?php

namespace Modules\Shared\Infrastructure\Bus;

use Modules\Shared\Application\Query;

/**
 * QueryBus 介面
 * 用於分派 Query 到對應的 Handler
 * Infrastructure 層的介面定義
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
     * @param Query $query
     * @return mixed
     */
    public function dispatch(Query $query): mixed;
}
