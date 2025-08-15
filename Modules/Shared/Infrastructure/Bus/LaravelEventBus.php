<?php

namespace Modules\Shared\Infrastructure\Bus;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Application\EventBus as ApplicationEventBus;
use Modules\Shared\Infrastructure\Bus\EventBus as InfrastructureEventBus;
use Illuminate\Events\Dispatcher;

/**
 * Laravel 事件匯流排實現
 * 同時實作 Application 和 Infrastructure 層的介面
 */
class LaravelEventBus implements ApplicationEventBus, InfrastructureEventBus
{
    private array $listeners = [];
    
    public function __construct(
        private readonly Dispatcher $dispatcher
    ) {}
    
    /**
     * 分派單個事件
     */
    public function dispatch(DomainEvent $event): void
    {
        $eventClass = get_class($event);
        
        if (isset($this->listeners[$eventClass])) {
            foreach ($this->listeners[$eventClass] as $listenerClass) {
                $listener = app($listenerClass);
                $listener->handle($event);
            }
        }
        
        // 同時使用 Laravel 的事件系統
        $this->dispatcher->dispatch($event);
    }
    
    /**
     * 分派多個事件
     */
    public function dispatchAll(array $events): void
    {
        foreach ($events as $event) {
            if ($event instanceof DomainEvent) {
                $this->dispatch($event);
            }
        }
    }
    
    /**
     * 註冊事件監聽器
     */
    public function register(string $eventClass, string $listenerClass): void
    {
        if (!isset($this->listeners[$eventClass])) {
            $this->listeners[$eventClass] = [];
        }
        
        $this->listeners[$eventClass][] = $listenerClass;
    }
}
