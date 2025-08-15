<?php

namespace Modules\Shared\Application;

use Modules\Shared\Domain\Events\DomainEvent;

/**
 * 事件匯流排介面
 * 用於分派領域事件到對應的監聽器
 */
interface EventBus
{
    /**
     * 分派事件
     */
    public function dispatch(DomainEvent $event): void;
    
    /**
     * 分派多個事件
     */
    public function dispatchAll(array $events): void;
    
    /**
     * 註冊事件監聽器
     */
    public function register(string $eventClass, string $listenerClass): void;
}
