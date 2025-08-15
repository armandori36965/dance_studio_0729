<?php

namespace Modules\Shared\Infrastructure\Bus;

use Modules\Shared\Application\Command;
use Modules\Shared\Application\CommandBus as ApplicationCommandBus;
use Modules\Shared\Infrastructure\Bus\CommandBus as InfrastructureCommandBus;
use Illuminate\Container\Container;

/**
 * Laravel 命令匯流排實現
 * 同時實作 Application 和 Infrastructure 層的介面
 */
class LaravelCommandBus implements ApplicationCommandBus, InfrastructureCommandBus
{
    private array $handlers = [];
    
    public function __construct(
        private readonly Container $container
    ) {}
    
    /**
     * 分派命令
     */
    public function dispatch(Command $command): mixed
    {
        $commandClass = get_class($command);
        
        if (!isset($this->handlers[$commandClass])) {
            throw new \InvalidArgumentException("未找到命令 {$commandClass} 的處理器");
        }
        
        $handlerClass = $this->handlers[$commandClass];
        $handler = $this->container->make($handlerClass);
        
        return $handler->handle($command);
    }
    
    /**
     * 註冊命令處理器
     */
    public function register(string $commandClass, string $handlerClass): void
    {
        $this->handlers[$commandClass] = $handlerClass;
    }

    /**
     * 處理命令（Application 層介面要求）
     */
    public function handle(Command $command): mixed
    {
        return $this->dispatch($command);
    }
}
