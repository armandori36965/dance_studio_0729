<?php

namespace Modules\Shared\Application;

/**
 * 查詢匯流排介面
 *
 * 定義查詢匯流排的基本契約，用於處理 CQRS 模式中的查詢
 */
interface QueryBus
{
    /**
     * 處理查詢
     *
     * @param object $query 查詢物件
     * @return mixed 查詢結果
     */
    public function handle(object $query): mixed;

    /**
     * 分派查詢（別名方法）
     *
     * @param object $query 查詢物件
     * @return mixed 查詢結果
     */
    public function dispatch(object $query): mixed;

    /**
     * 註冊查詢處理器
     *
     * @param string $queryClass 查詢類別名稱
     * @param string $handlerClass 處理器類別名稱
     * @return void
     */
    public function register(string $queryClass, string $handlerClass): void;

    /**
     * 檢查查詢是否已註冊
     *
     * @param string $queryClass 查詢類別名稱
     * @return bool
     */
    public function hasHandler(string $queryClass): bool;
}
