<?php

namespace Modules\Shared\Infrastructure\Bus;

use Modules\Shared\Application\QueryBus;
use Illuminate\Container\Container;

/**
 * Laravel QueryBus 實現
 *
 * 使用 Laravel 容器來解析和執行查詢處理器
 */
class LaravelQueryBus implements QueryBus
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
     * 處理查詢
     *
     * @param object $query 查詢物件
     * @return mixed 查詢結果
     */
    public function handle(object $query): mixed
    {
        return $this->dispatch($query);
    }

    /**
     * 分派查詢（別名方法）
     *
     * @param object $query 查詢物件
     * @return mixed 查詢結果
     */
    public function dispatch(object $query): mixed
    {
        $queryClass = get_class($query);

        if (!isset($this->handlers[$queryClass])) {
            throw new \InvalidArgumentException("No handler registered for query: {$queryClass}");
        }

        $handlerClass = $this->handlers[$queryClass];
        $handler = $this->container->make($handlerClass);

        if (!method_exists($handler, 'handle')) {
            throw new \InvalidArgumentException("Handler {$handlerClass} must have a handle method");
        }

        return $handler->handle($query);
    }

    /**
     * 註冊查詢處理器
     *
     * @param string $queryClass 查詢類別名稱
     * @param string $handlerClass 處理器類別名稱
     * @return void
     */
    public function register(string $queryClass, string $handlerClass): void
    {
        $this->handlers[$queryClass] = $handlerClass;
    }

    /**
     * 檢查查詢是否已註冊
     *
     * @param string $queryClass 查詢類別名稱
     * @return bool
     */
    public function hasHandler(string $queryClass): bool
    {
        return isset($this->handlers[$queryClass]);
    }
}
