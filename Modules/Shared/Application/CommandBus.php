<?php

namespace Modules\Shared\Application;

use Modules\Shared\Application\Command;

/**
 * 命令匯流排介面
 * 用於分派命令到對應的處理器
 */
interface CommandBus
{
    /**
     * 分派命令
     */
    public function dispatch(Command $command): mixed;
    
    /**
     * 處理命令（Application 層介面要求）
     */
    public function handle(Command $command): mixed;
    
    /**
     * 註冊命令處理器
     */
    public function register(string $commandClass, string $handlerClass): void;
}
