<?php

namespace Modules\Shared\Infrastructure\Bus;

use Modules\Shared\Application\Query;
use Modules\Shared\Application\QueryBus as ApplicationQueryBus;
use Modules\Shared\Infrastructure\Bus\QueryBus as InfrastructureQueryBus;
use Illuminate\Container\Container;

/**
 * Laravel 查詢匯流排實現
 * 同時實作 Application 和 Infrastructure 層的介面
 */
class LaravelQueryBus implements ApplicationQueryBus, InfrastructureQueryBus
{
    private array $handlers = [];
    
    public function __construct(
        private readonly Container $container
    ) {}
    
    /**
     * 分派查詢
     */
    public function handle(Query $query): mixed
    {
        $queryClass = get_class($query);
        
        if (!isset($this->handlers[$queryClass])) {
            throw new \InvalidArgumentException("未找到查詢 {$queryClass} 的處理器");
        }
        
        $handlerClass = $this->handlers[$queryClass];
        $handler = $this->container->make($handlerClass);
        
        return $handler->handle($query);
    }
    
    /**
     * 註冊查詢處理器
     */
    public function register(string $queryClass, string $handlerClass): void
    {
        $this->handlers[$queryClass] = $handlerClass;
    }

    /**
     * 分派查詢（Infrastructure 層介面要求）
     */
    public function dispatch(Query $query): mixed
    {
        return $this->handle($query);
    }
}
