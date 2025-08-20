<?php

namespace Modules\Shared\Infrastructure\Bus;

use Modules\Shared\Application\CommandBus;
use Illuminate\Container\Container;

/**
 * Laravel CommandBus 實現
 *
 * 使用 Laravel 容器來解析和執行命令處理器
 */
class LaravelCommandBus implements CommandBus
{
    /**
     * @var Container
     */
    private Container $container;

    /**
     * @var array
     */
    private array $handlers = [];

    /**
     * 建構函數
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * 註冊命令處理器
     *
     * @param string $commandClass 命令類別名稱
     * @param string $handlerClass 處理器類別名稱
     * @return void
     */
    public function register(string $commandClass, string $handlerClass): void
    {
        $this->handlers[$commandClass] = $handlerClass;
    }

    /**
     * 分派命令
     *
     * @param object $command 命令物件
     * @return mixed 命令處理結果
     */
    public function dispatch(object $command): mixed
    {
        $commandClass = get_class($command);

        if (!isset($this->handlers[$commandClass])) {
            throw new \InvalidArgumentException("No handler registered for command: {$commandClass}");
        }

        $handlerClass = $this->handlers[$commandClass];
        $handler = $this->container->make($handlerClass);

        if (!method_exists($handler, 'handle')) {
            throw new \InvalidArgumentException("Handler {$handlerClass} must have a handle method");
        }

        return $handler->handle($command);
    }

    /**
     * 檢查命令是否已註冊
     *
     * @param string $commandClass 命令類別名稱
     * @return bool
     */
    public function hasHandler(string $commandClass): bool
    {
        return isset($this->handlers[$commandClass]);
    }
}
