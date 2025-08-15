<?php

namespace Modules\Shared\Application;

use Modules\Shared\Application\Command;

/**
 * 命令處理器基類
 * 所有命令處理器都應該繼承此類
 */
abstract class CommandHandler
{
    /**
     * 處理命令
     */
    abstract public function handle(Command $command): mixed;
    
    /**
     * 驗證命令
     */
    protected function validateCommand(Command $command): bool
    {
        // 子類可以重寫此方法進行額外驗證
        return true;
    }
    
    /**
     * 執行命令前的準備工作
     */
    protected function beforeHandle(Command $command): void
    {
        // 子類可以重寫此方法進行準備工作
    }
    
    /**
     * 執行命令後的清理工作
     */
    protected function afterHandle(Command $command, mixed $result): void
    {
        // 子類可以重寫此方法進行清理工作
    }
}
