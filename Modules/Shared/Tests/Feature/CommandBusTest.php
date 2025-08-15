<?php

namespace Modules\Shared\Tests\Feature;

use Tests\TestCase;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\Command;
use Modules\Shared\Application\CommandHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * CommandBus 整合測試
 */
class CommandBusTest extends TestCase
{
    use RefreshDatabase;

    private CommandBus $commandBus;

    protected function setUp(): void
    {
        parent::setUp();
        $this->commandBus = app(\Modules\Shared\Application\CommandBus::class);
    }

    /**
     * 測試命令分發
     */
    public function test_command_dispatch(): void
    {
        // 註冊測試處理器
        $this->commandBus->register(TestCommand::class, TestCommandHandler::class);
        
        // 創建測試命令
        $command = new TestCommand('test data');

        // 分發命令
        $result = $this->commandBus->dispatch($command);

        // 驗證結果
        $this->assertEquals('test data processed', $result);
    }

    /**
     * 測試命令處理器註冊
     */
    public function test_command_handler_registration(): void
    {
        // 註冊測試處理器
        $this->commandBus->register(TestCommand::class, TestCommandHandler::class);

        $command = new TestCommand('test');
        $result = $this->commandBus->dispatch($command);

        $this->assertEquals('test processed', $result);
    }

    /**
     * 測試命令處理器異常處理
     */
    public function test_command_handler_exception(): void
    {
        // 註冊測試處理器
        $this->commandBus->register(TestCommand::class, TestCommandHandler::class);
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Command processing failed');

        $command = new TestCommand('error');
        $this->commandBus->dispatch($command);
    }
}

/**
 * 測試命令
 */
class TestCommand implements Command
{
    public function __construct(
        public readonly string $data
    ) {}
}

/**
 * 測試命令處理器
 */
class TestCommandHandler extends CommandHandler
{
    public function handle(Command $command): mixed
    {
        if (!($command instanceof TestCommand)) {
            throw new \InvalidArgumentException('Invalid command type');
        }

        if ($command->data === 'error') {
            throw new \Exception('Command processing failed');
        }

        return $command->data . ' processed';
    }
}
