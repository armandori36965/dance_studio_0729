<?php

namespace Modules\Shared\Infrastructure\Bus;

use Modules\Shared\Application\EventBus;
use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;

/**
 * Laravel EventBus 實現
 *
 * 使用 Laravel 事件系統來分派事件
 */
class LaravelEventBus implements EventBus
{
    /**
     * @var Container
     */
    private Container $container;

    /**
     * @var Dispatcher
     */
    private Dispatcher $dispatcher;

    /**
     * @var array
     */
    private array $listeners = [];

    /**
     * 建構函數
     */
    public function __construct(Container $container, Dispatcher $dispatcher)
    {
        $this->container = $container;
        $this->dispatcher = $dispatcher;
    }

    /**
     * 分派單一事件
     *
     * @param object $event 事件物件
     * @return void
     */
    public function dispatch(object $event): void
    {
        $eventClass = get_class($event);

        if (isset($this->listeners[$eventClass])) {
            foreach ($this->listeners[$eventClass] as $listenerClass) {
                $listener = $this->container->make($listenerClass);

                if (method_exists($listener, 'handle')) {
                    $listener->handle($event);
                }
            }
        }

        // 同時使用 Laravel 的事件系統
        $this->dispatcher->dispatch($event);
    }

    /**
     * 分派多個事件
     *
     * @param array $events 事件陣列
     * @return void
     */
    public function dispatchAll(array $events): void
    {
        foreach ($events as $event) {
            $this->dispatch($event);
        }
    }

    /**
     * 註冊事件監聽器
     *
     * @param string $eventClass 事件類別名稱
     * @param string $listenerClass 監聽器類別名稱
     * @return void
     */
    public function register(string $eventClass, string $listenerClass): void
    {
        if (!isset($this->listeners[$eventClass])) {
            $this->listeners[$eventClass] = [];
        }

        $this->listeners[$eventClass][] = $listenerClass;
    }

    /**
     * 檢查事件是否已註冊監聽器
     *
     * @param string $eventClass 事件類別名稱
     * @return bool
     */
    public function hasListeners(string $eventClass): bool
    {
        return isset($this->listeners[$eventClass]) && !empty($this->listeners[$eventClass]);
    }
}
