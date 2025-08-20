<?php

namespace Modules\Shared\Infrastructure\Bus;

use Modules\Shared\Application\Commands\SendNotificationCommand;

/**
 * CommandBus 介面
 * 用於分派 Command 到對應的 Handler
 */
interface CommandBus
{
    /**
     * 註冊命令處理器
     *
     * @param string $commandClass
     * @param string $handlerClass
     */
    public function register(string $commandClass, string $handlerClass): void;

    /**
     * 分派 Command
     *
     * @param SendNotificationCommand $command
     * @return mixed
     */
    public function dispatch(SendNotificationCommand $command): mixed;
}
