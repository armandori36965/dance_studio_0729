<?php

namespace Modules\Shared\Tests\Unit\Infrastructure\Cache;

use Tests\TestCase;
use Modules\Shared\Infrastructure\Cache\CacheRepository;
use Modules\Shared\Infrastructure\Cache\CacheService;
use Modules\Shared\Infrastructure\Cache\Strategies\CacheStrategy;
use Mockery;

/**
 * CacheService 單元測試
 */
class CacheServiceTest extends TestCase
{
    private CacheRepository $cacheService;
    private CacheStrategy $strategy;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->strategy = Mockery::mock(CacheStrategy::class);
        $this->cacheService = new CacheRepository($this->strategy);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * 測試獲取快取值
     */
    public function test_get_cache_value(): void
    {
        $key = 'test_key';
        $expectedValue = 'test_value';
        $defaultValue = 'default_value';

        $this->strategy->shouldReceive('get')
            ->once()
            ->with($key, $defaultValue)
            ->andReturn($expectedValue);

        $result = $this->cacheService->get($key, $defaultValue);

        $this->assertEquals($expectedValue, $result);
    }

    /**
     * 測試設置快取值
     */
    public function test_put_cache_value(): void
    {
        $key = 'test_key';
        $value = 'test_value';
        $ttl = 3600;

        $this->strategy->shouldReceive('put')
            ->once()
            ->with($key, $value, $ttl)
            ->andReturn(true);

        $result = $this->cacheService->put($key, $value, $ttl);

        $this->assertTrue($result);
    }

    /**
     * 測試檢查快取是否存在
     */
    public function test_has_cache_key(): void
    {
        $key = 'test_key';

        $this->strategy->shouldReceive('has')
            ->once()
            ->with($key)
            ->andReturn(true);

        $result = $this->cacheService->has($key);

        $this->assertTrue($result);
    }

    /**
     * 測試刪除快取值
     */
    public function test_forget_cache_key(): void
    {
        $key = 'test_key';

        $this->strategy->shouldReceive('forget')
            ->once()
            ->with($key)
            ->andReturn(true);

        $result = $this->cacheService->forget($key);

        $this->assertTrue($result);
    }

    /**
     * 測試清除所有快取
     */
    public function test_flush_cache(): void
    {
        $this->strategy->shouldReceive('flush')
            ->once()
            ->andReturn(true);

        $result = $this->cacheService->flush();

        $this->assertTrue($result);
    }

    /**
     * 測試獲取或設置快取值
     */
    public function test_remember_cache_value(): void
    {
        $key = 'test_key';
        $ttl = 3600;
        $expectedValue = 'cached_value';
        $callback = function () {
            return 'cached_value';
        };

        $this->strategy->shouldReceive('remember')
            ->once()
            ->with($key, $ttl, $callback)
            ->andReturn($expectedValue);

        $result = $this->cacheService->remember($key, $ttl, $callback);

        $this->assertEquals($expectedValue, $result);
    }

    /**
     * 測試增加計數器
     */
    public function test_increment_counter(): void
    {
        $key = 'counter_key';
        $value = 5;
        $expectedResult = 10;

        $this->strategy->shouldReceive('increment')
            ->once()
            ->with($key, $value)
            ->andReturn($expectedResult);

        $result = $this->cacheService->increment($key, $value);

        $this->assertEquals($expectedResult, $result);
    }

    /**
     * 測試減少計數器
     */
    public function test_decrement_counter(): void
    {
        $key = 'counter_key';
        $value = 3;
        $expectedResult = 7;

        $this->strategy->shouldReceive('decrement')
            ->once()
            ->with($key, $value)
            ->andReturn($expectedResult);

        $result = $this->cacheService->decrement($key, $value);

        $this->assertEquals($expectedResult, $result);
    }

    /**
     * 測試設置多個快取值
     */
    public function test_put_many_cache_values(): void
    {
        $values = [
            'key1' => 'value1',
            'key2' => 'value2',
            'key3' => 'value3'
        ];
        $ttl = 1800;

        $this->strategy->shouldReceive('putMany')
            ->once()
            ->with($values, $ttl)
            ->andReturn(true);

        $result = $this->cacheService->putMany($values, $ttl);

        $this->assertTrue($result);
    }

    /**
     * 測試獲取多個快取值
     */
    public function test_get_many_cache_values(): void
    {
        $keys = ['key1', 'key2', 'key3'];
        $expectedValues = [
            'key1' => 'value1',
            'key2' => 'value2',
            'key3' => 'value3'
        ];

        $this->strategy->shouldReceive('getMany')
            ->once()
            ->with($keys)
            ->andReturn($expectedValues);

        $result = $this->cacheService->getMany($keys);

        $this->assertEquals($expectedValues, $result);
    }

    /**
     * 測試快取策略切換
     */
    public function test_cache_strategy_switching(): void
    {
        // 創建新的策略
        $newStrategy = Mockery::mock(CacheStrategy::class);
        
        // 創建新的快取服務實例
        $newCacheService = new CacheRepository($newStrategy);

        $key = 'test_key';
        $value = 'test_value';

        $newStrategy->shouldReceive('put')
            ->once()
            ->with($key, $value, 3600)
            ->andReturn(true);

        $newStrategy->shouldReceive('get')
            ->once()
            ->with($key, null)
            ->andReturn($value);

        // 測試新策略
        $putResult = $newCacheService->put($key, $value);
        $getResult = $newCacheService->get($key);

        $this->assertTrue($putResult);
        $this->assertEquals($value, $getResult);
    }

    /**
     * 測試快取操作失敗處理
     */
    public function test_cache_operation_failure(): void
    {
        $key = 'test_key';
        $value = 'test_value';

        // 模擬操作失敗
        $this->strategy->shouldReceive('put')
            ->once()
            ->with($key, $value, 3600)
            ->andReturn(false);

        $this->strategy->shouldReceive('get')
            ->once()
            ->with($key, null)
            ->andReturn(null);

        $this->strategy->shouldReceive('has')
            ->once()
            ->with($key)
            ->andReturn(false);

        $this->strategy->shouldReceive('forget')
            ->once()
            ->with($key)
            ->andReturn(false);

        // 測試失敗情況
        $putResult = $this->cacheService->put($key, $value);
        $getResult = $this->cacheService->get($key);
        $hasResult = $this->cacheService->has($key);
        $forgetResult = $this->cacheService->forget($key);

        $this->assertFalse($putResult);
        $this->assertNull($getResult);
        $this->assertFalse($hasResult);
        $this->assertFalse($forgetResult);
    }

    /**
     * 測試複雜資料結構的快取
     */
    public function test_cache_complex_data_structures(): void
    {
        $key = 'complex_data';
        $complexData = [
            'users' => [
                ['id' => 1, 'name' => 'John'],
                ['id' => 2, 'name' => 'Jane']
            ],
            'settings' => [
                'theme' => 'dark',
                'language' => 'zh-TW'
            ],
            'metadata' => [
                'created_at' => '2024-01-01',
                'version' => '1.0.0'
            ]
        ];

        $this->strategy->shouldReceive('put')
            ->once()
            ->with($key, $complexData, 3600)
            ->andReturn(true);

        $this->strategy->shouldReceive('get')
            ->once()
            ->with($key, null)
            ->andReturn($complexData);

        // 測試複雜資料
        $putResult = $this->cacheService->put($key, $complexData);
        $getResult = $this->cacheService->get($key);

        $this->assertTrue($putResult);
        $this->assertEquals($complexData, $getResult);
        $this->assertArrayHasKey('users', $getResult);
        $this->assertArrayHasKey('settings', $getResult);
        $this->assertArrayHasKey('metadata', $getResult);
    }

    /**
     * 測試快取 TTL 設定
     */
    public function test_cache_ttl_settings(): void
    {
        $key = 'ttl_test';
        $value = 'test_value';
        $shortTtl = 60; // 1 分鐘
        $longTtl = 86400; // 24 小時

        // 測試短 TTL
        $this->strategy->shouldReceive('put')
            ->once()
            ->with($key, $value, $shortTtl)
            ->andReturn(true);

        $result1 = $this->cacheService->put($key, $value, $shortTtl);
        $this->assertTrue($result1);

        // 測試長 TTL
        $this->strategy->shouldReceive('put')
            ->once()
            ->with($key . '_long', $value, $longTtl)
            ->andReturn(true);

        $result2 = $this->cacheService->put($key . '_long', $value, $longTtl);
        $this->assertTrue($result2);
    }

    /**
     * 測試快取效能
     */
    public function test_cache_performance(): void
    {
        $key = 'performance_test';
        $value = 'test_value';

        $this->strategy->shouldReceive('put')
            ->once()
            ->with($key, $value, 3600)
            ->andReturn(true);

        $this->strategy->shouldReceive('get')
            ->once()
            ->with($key, null)
            ->andReturn($value);

        // 測試寫入效能
        $startTime = microtime(true);
        $this->cacheService->put($key, $value);
        $writeTime = microtime(true) - $startTime;

        // 測試讀取效能
        $startTime = microtime(true);
        $this->cacheService->get($key);
        $readTime = microtime(true) - $startTime;

        // 驗證效能在合理範圍內（小於 10ms）
        $this->assertLessThan(0.01, $writeTime);
        $this->assertLessThan(0.01, $readTime);
    }
}
