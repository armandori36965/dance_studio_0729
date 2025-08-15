<?php

namespace Modules\Shared\Tests\Unit\Infrastructure\Bus;

use Tests\TestCase;
use Modules\Shared\Infrastructure\Bus\LaravelCommandBus;
use Modules\Shared\Application\Commands\SendNotificationCommand;
use Modules\Shared\Application\CommandHandlers\SendNotificationCommandHandler;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Illuminate\Container\Container;
use Mockery;

class CommandBusTest extends TestCase
{
    private LaravelCommandBus $commandBus;
    private Container $container;
    private NotificationService $notificationService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->container = new Container();
        $this->commandBus = new LaravelCommandBus($this->container);
        $this->notificationService = Mockery::mock(NotificationService::class);
        
        // 註冊模擬服務
        $this->container->instance(NotificationService::class, $this->notificationService);
        
        // 註冊命令處理器
        $this->commandBus->register(
            SendNotificationCommand::class,
            SendNotificationCommandHandler::class
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * 測試命令分派
     */
    public function test_dispatch_command(): void
    {
        // 準備測試資料
        $command = new SendNotificationCommand(
            'success',
            '測試訊息',
            '測試標題'
        );

        // 模擬通知服務回應
        $this->notificationService
            ->shouldReceive('success')
            ->once()
            ->with('測試訊息', '測試標題')
            ->andReturn([
                'type' => 'success',
                'title' => '測試標題',
                'message' => '測試訊息'
            ]);

        // 執行命令
        $result = $this->commandBus->dispatch($command);

        // 驗證結果
        $this->assertNotNull($result);
        $this->assertEquals('success', $result->type);
        $this->assertEquals('測試訊息', $result->message);
        $this->assertEquals('測試標題', $result->title);
    }

    /**
     * 測試未註冊的命令處理器
     */
    public function test_dispatch_unregistered_command(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('未找到命令');

        // 創建未註冊的命令
        $unregisteredCommand = new class implements \Modules\Shared\Application\Command {};

        $this->commandBus->dispatch($unregisteredCommand);
    }

    /**
     * 測試命令處理器註冊
     */
    public function test_register_command_handler(): void
    {
        $commandClass = SendNotificationCommand::class;
        $handlerClass = SendNotificationCommandHandler::class;

        // 註冊新的命令處理器
        $this->commandBus->register($commandClass, $handlerClass);

        // 驗證註冊成功（通過反射檢查私有屬性）
        $reflection = new \ReflectionClass($this->commandBus);
        $handlersProperty = $reflection->getProperty('handlers');
        $handlersProperty->setAccessible(true);
        $handlers = $handlersProperty->getValue($this->commandBus);

        $this->assertArrayHasKey($commandClass, $handlers);
        $this->assertEquals($handlerClass, $handlers[$commandClass]);
    }

    /**
     * 測試命令處理器重複註冊
     */
    public function test_register_duplicate_command_handler(): void
    {
        $commandClass = SendNotificationCommand::class;
        $handlerClass = SendNotificationCommandHandler::class;

        // 第一次註冊
        $this->commandBus->register($commandClass, $handlerClass);

        // 第二次註冊（應該覆蓋第一次）
        $this->commandBus->register($commandClass, $handlerClass);

        // 驗證仍然可以正常分派
        $command = new SendNotificationCommand('info', '測試訊息');
        
        $this->notificationService
            ->shouldReceive('info')
            ->once()
            ->andReturn(['type' => 'info', 'message' => '測試訊息']);

        $result = $this->commandBus->dispatch($command);
        $this->assertNotNull($result);
    }

    /**
     * 測試命令處理器異常處理
     */
    public function test_command_handler_exception(): void
    {
        // 創建會拋出異常的模擬處理器
        $mockHandler = Mockery::mock(SendNotificationCommandHandler::class);
        $mockHandler->shouldReceive('handle')
            ->once()
            ->andThrow(new \Exception('處理器異常'));

        $this->container->instance(SendNotificationCommandHandler::class, $mockHandler);

        $command = new SendNotificationCommand('error', '測試訊息');

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('處理器異常');

        $this->commandBus->dispatch($command);
    }

    /**
     * 測試多個命令處理器
     */
    public function test_multiple_command_handlers(): void
    {
        // 註冊多個命令處理器
        $this->commandBus->register(
            SendNotificationCommand::class,
            SendNotificationCommandHandler::class
        );

        // 測試第一個命令
        $command1 = new SendNotificationCommand('success', '成功訊息');
        $this->notificationService
            ->shouldReceive('success')
            ->once()
            ->andReturn(['type' => 'success', 'message' => '成功訊息']);

        $result1 = $this->commandBus->dispatch($command1);
        $this->assertEquals('success', $result1->type);

        // 測試第二個命令
        $command2 = new SendNotificationCommand('error', '錯誤訊息');
        $this->notificationService
            ->shouldReceive('error')
            ->once()
            ->andReturn(['type' => 'error', 'message' => '錯誤訊息']);

        $result2 = $this->commandBus->dispatch($command2);
        $this->assertEquals('error', $result2->type);
    }
}
