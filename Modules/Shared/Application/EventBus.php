<?php

namespace Modules\Shared\Application;

/**
 * 事件匯流排介面
 *
 * 定義事件匯流排的基本契約，用於處理領域事件
 */
interface EventBus
{
    /**
     * 分派單一事件
     *
     * @param object $event 事件物件
     * @return void
     */
    public function dispatch(object $event): void;

    /**
     * 分派多個事件
     *
     * @param array $events 事件陣列
     * @return void
     */
    public function dispatchAll(array $events): void;

    /**
     * 註冊事件監聽器
     *
     * @param string $eventClass 事件類別名稱
     * @param string $listenerClass 監聽器類別名稱
     * @return void
     */
    public function register(string $eventClass, string $listenerClass): void;

    /**
     * 檢查事件是否已註冊監聽器
     *
     * @param string $eventClass 事件類別名稱
     * @return bool
     */
    public function hasListeners(string $eventClass): bool;
}
