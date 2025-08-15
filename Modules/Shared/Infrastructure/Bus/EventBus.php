<?php

namespace Modules\Shared\Infrastructure\Bus;

use Modules\Shared\Domain\Events\DomainEvent;

/**
 * EventBus 介面
 * 用於分派領域事件
 */
interface EventBus
{
    /**
     * 分派單個事件
     *
     * @param DomainEvent $event
     * @return void
     */
    public function dispatch(DomainEvent $event): void;
    
    /**
     * 分派多個事件
     *
     * @param array $events
     * @return void
     */
    public function dispatchAll(array $events): void;
    
    /**
     * 註冊事件監聽器
     *
     * @param string $eventClass
     * @param string $listenerClass
     * @return void
     */
    public function register(string $eventClass, string $listenerClass): void;
}
