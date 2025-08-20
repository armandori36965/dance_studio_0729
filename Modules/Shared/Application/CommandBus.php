<?php

namespace Modules\Shared\Application;

/**
 * 命令匯流排介面
 *
 * 定義命令匯流排的基本契約，用於處理 CQRS 模式中的命令
 */
interface CommandBus
{
    /**
     * 分派命令
     *
     * @param object $command 命令物件
     * @return mixed 命令處理結果
     */
    public function dispatch(object $command): mixed;

    /**
     * 註冊命令處理器
     *
     * @param string $commandClass 命令類別名稱
     * @param string $handlerClass 處理器類別名稱
     * @return void
     */
    public function register(string $commandClass, string $handlerClass): void;

    /**
     * 檢查命令是否已註冊
     *
     * @param string $commandClass 命令類別名稱
     * @return bool
     */
    public function hasHandler(string $commandClass): bool;
}
