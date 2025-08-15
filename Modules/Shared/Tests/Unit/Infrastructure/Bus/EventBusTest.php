<?php

namespace Modules\Shared\Tests\Unit\Infrastructure\Bus;

use Tests\TestCase;
use Modules\Shared\Infrastructure\Bus\LaravelEventBus;
use Modules\Shared\Domain\Events\DomainEvent;
use Illuminate\Events\Dispatcher;
use Mockery;

/**
 * EventBus 單元測試
 */
class EventBusTest extends TestCase
{
    private LaravelEventBus $eventBus;
    private Dispatcher $dispatcher;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->dispatcher = Mockery::mock(Dispatcher::class);
        $this->eventBus = new LaravelEventBus($this->dispatcher);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * 測試事件分派
     */
    public function test_dispatch_event(): void
    {
        // 創建測試事件
        $event = new TestDomainEvent('test-data');
        
        // 創建模擬監聽器
        $listener = Mockery::mock(TestEventListener::class);
        $listener->shouldReceive('handle')
            ->once()
            ->with($event);
        
        // 模擬 dispatcher
        $this->dispatcher->shouldReceive('dispatch')
            ->once()
            ->with($event);

        // 註冊監聽器
        app()->instance(TestEventListener::class, $listener);
        $this->eventBus->register(TestDomainEvent::class, TestEventListener::class);
        
        // 分派事件
        $this->eventBus->dispatch($event);
        
        // 驗證事件已分派
        $this->assertTrue(true);
    }

    /**
     * 測試未註冊的事件監聽器
     */
    public function test_dispatch_unregistered_event(): void
    {
        $event = new TestDomainEvent('test-data');
        
        // 模擬 dispatcher
        $this->dispatcher->shouldReceive('dispatch')
            ->once()
            ->with($event);
        
        // 分派未註冊的事件應該不會拋出異常
        $this->eventBus->dispatch($event);
        
        // 驗證沒有異常拋出
        $this->assertTrue(true);
    }

    /**
     * 測試監聽器註冊
     */
    public function test_register_listener(): void
    {
        $eventClass = TestDomainEvent::class;
        $listenerClass = TestEventListener::class;
        
        $this->eventBus->register($eventClass, $listenerClass);
        
        // 模擬 dispatcher
        $this->dispatcher->shouldReceive('dispatch')
            ->once()
            ->with(Mockery::type(TestDomainEvent::class));

        // 驗證註冊成功（通過分派事件測試）
        $event = new TestDomainEvent('test-data');
        $listener = Mockery::mock(TestEventListener::class);
        $listener->shouldReceive('handle')->once()->with($event);
        
        app()->instance(TestEventListener::class, $listener);
        
        $this->eventBus->dispatch($event);
        
        // 驗證事件已分派
        $this->assertTrue(true);
    }

    /**
     * 測試事件分派效能
     */
    public function test_event_dispatch_performance(): void
    {
        $event = new TestDomainEvent('test-data');
        
        // 創建快速響應的監聽器
        $listener = Mockery::mock(TestEventListener::class);
        $listener->shouldReceive('handle')->once()->with($event);
        
        // 模擬 dispatcher
        $this->dispatcher->shouldReceive('dispatch')
            ->once()
            ->with($event);

        app()->instance(TestEventListener::class, $listener);
        $this->eventBus->register(TestDomainEvent::class, TestEventListener::class);
        
        $startTime = microtime(true);
        $this->eventBus->dispatch($event);
        $endTime = microtime(true);
        
        $executionTime = $endTime - $startTime;
        
        // 驗證執行時間在合理範圍內（小於 100ms）
        $this->assertLessThan(0.1, $executionTime);
    }
}

/**
 * 測試領域事件
 */
class TestDomainEvent extends DomainEvent
{
    private string $data;

    public function __construct(string $data)
    {
        parent::__construct();
        $this->data = $data;
    }

    public function getData(): string
    {
        return $this->data;
    }

    public function getEventName(): string
    {
        return 'TestDomainEvent';
    }
}

/**
 * 測試事件監聽器
 */
class TestEventListener
{
    public function handle(TestDomainEvent $event): void
    {
        // 測試處理邏輯
    }
}
