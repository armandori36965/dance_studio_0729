<?php

namespace Modules\Shared\Infrastructure\Bus;

/**
 * EventBus 介面
 * 用於分派事件到對應的監聽器
 */
interface EventBus
{
    /**
     * 註冊事件監聽器
     *
     * @param string $eventClass
     * @param string $listenerClass
     */
    public function register(string $eventClass, string $listenerClass): void;

    /**
     * 分派事件
     *
     * @param object $event
     */
    public function dispatch(object $event): void;

    /**
     * 分派多個事件
     *
     * @param array $events
     */
    public function dispatchMultiple(array $events): void;
}
