<?php

namespace Modules\Shared\Tests\Unit\Infrastructure\Bus;

use Tests\TestCase;
use Modules\Shared\Infrastructure\Bus\LaravelQueryBus;
use Modules\Shared\Application\Query;
use Illuminate\Container\Container;
use Mockery;

/**
 * QueryBus 單元測試
 */
class QueryBusTest extends TestCase
{
    private LaravelQueryBus $queryBus;
    private Container $container;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->container = new Container();
        $this->queryBus = new LaravelQueryBus($this->container);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * 測試查詢分派
     */
    public function test_dispatch_query(): void
    {
        // 準備測試資料
        $query = new TestQuery('test-data');
        $expectedResult = ['result' => 'test-result'];

        // 模擬查詢處理器回應
        $handler = Mockery::mock(TestQueryHandler::class);
        $handler->shouldReceive('handle')
            ->once()
            ->with($query)
            ->andReturn($expectedResult);

        // 註冊查詢處理器
        $this->container->instance(TestQueryHandler::class, $handler);
        $this->queryBus->register(TestQuery::class, TestQueryHandler::class);

        // 執行查詢
        $result = $this->queryBus->dispatch($query);

        // 驗證結果
        $this->assertEquals($expectedResult, $result);
    }

    /**
     * 測試未註冊的查詢處理器
     */
    public function test_dispatch_unregistered_query(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('未找到查詢');

        // 創建未註冊的查詢
        $unregisteredQuery = new TestQuery('test-data');

        $this->queryBus->dispatch($unregisteredQuery);
    }

    /**
     * 測試查詢處理器註冊
     */
    public function test_register_query_handler(): void
    {
        $queryClass = TestQuery::class;
        $handlerClass = TestQueryHandler::class;

        // 註冊新的查詢處理器
        $this->queryBus->register($queryClass, $handlerClass);

        // 驗證註冊成功（通過分派查詢測試）
        $query = new TestQuery('test-data');
        $handler = Mockery::mock(TestQueryHandler::class);
        $handler->shouldReceive('handle')->once()->with($query)->andReturn(['success' => true]);

        $this->container->instance(TestQueryHandler::class, $handler);

        $result = $this->queryBus->dispatch($query);
        $this->assertEquals(['success' => true], $result);
    }

    /**
     * 測試查詢處理器異常
     */
    public function test_query_handler_exception(): void
    {
        $query = new TestQuery('test-data');

        // 模擬會拋出異常的處理器
        $handler = Mockery::mock(TestQueryHandler::class);
        $handler->shouldReceive('handle')
            ->once()
            ->with($query)
            ->andThrow(new \Exception('查詢處理器錯誤'));

        $this->container->instance(TestQueryHandler::class, $handler);
        $this->queryBus->register(TestQuery::class, TestQueryHandler::class);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('查詢處理器錯誤');

        $this->queryBus->dispatch($query);
    }

    /**
     * 測試查詢分派效能
     */
    public function test_query_dispatch_performance(): void
    {
        $query = new TestQuery('test-data');
        $handler = Mockery::mock(TestQueryHandler::class);
        $handler->shouldReceive('handle')->once()->with($query)->andReturn(['result' => 'test']);

        $this->container->instance(TestQueryHandler::class, $handler);
        $this->queryBus->register(TestQuery::class, TestQueryHandler::class);

        $startTime = microtime(true);
        $this->queryBus->dispatch($query);
        $endTime = microtime(true);

        $executionTime = $endTime - $startTime;

        // 驗證執行時間在合理範圍內（小於 100ms）
        $this->assertLessThan(0.1, $executionTime);
    }
}

/**
 * 測試查詢
 */
class TestQuery implements Query
{
    public function __construct(
        public readonly string $data
    ) {}
}

/**
 * 測試查詢處理器
 */
class TestQueryHandler
{
    public function handle(TestQuery $query): array
    {
        return ['result' => 'processed: ' . $query->data];
    }
}
