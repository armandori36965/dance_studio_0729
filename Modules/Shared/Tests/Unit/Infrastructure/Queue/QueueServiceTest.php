<?php

namespace Modules\Shared\Tests\Unit\Infrastructure\Queue;

use Tests\TestCase;
use Modules\Shared\Infrastructure\Queue\QueueService;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Mockery;

/**
 * QueueService 單元測試
 */
class QueueServiceTest extends TestCase
{
    private QueueService $queueService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->queueService = new QueueService('default');
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * 測試推送任務到佇列
     */
    public function test_push_job_to_queue(): void
    {
        $job = new TestJob();
        $queue = 'test_queue';

        // 模擬 Queue facade
        Queue::shouldReceive('connection')
            ->once()
            ->with('default')
            ->andReturnSelf();

        Queue::shouldReceive('push')
            ->once()
            ->with($job, [], $queue)
            ->andReturn(true);

        $result = $this->queueService->push($job, $queue);

        $this->assertTrue($result);
    }

    /**
     * 測試延遲推送任務
     */
    public function test_later_job_to_queue(): void
    {
        $job = new TestJob();
        $queue = 'test_queue';
        $delay = 300; // 5 分鐘

        // 模擬 Queue facade
        Queue::shouldReceive('connection')
            ->once()
            ->with('default')
            ->andReturnSelf();

        Queue::shouldReceive('later')
            ->once()
            ->with($delay, $job, [], $queue)
            ->andReturn(true);

        $result = $this->queueService->later($delay, $job, $queue);

        $this->assertTrue($result);
    }

    /**
     * 測試獲取佇列大小
     */
    public function test_get_queue_size(): void
    {
        $queue = 'test_queue';
        $expectedSize = 10;

        // 模擬 Queue facade
        Queue::shouldReceive('connection')
            ->once()
            ->with('default')
            ->andReturnSelf();

        Queue::shouldReceive('size')
            ->once()
            ->with($queue)
            ->andReturn($expectedSize);

        $result = $this->queueService->size($queue);

        $this->assertEquals($expectedSize, $result);
    }

    /**
     * 測試清除佇列
     */
    public function test_clear_queue(): void
    {
        $queue = 'test_queue';

        // 模擬 DB facade
        DB::shouldReceive('table')
            ->once()
            ->with('jobs')
            ->andReturnSelf();

        DB::shouldReceive('where')
            ->once()
            ->with('queue', $queue)
            ->andReturnSelf();

        DB::shouldReceive('delete')
            ->once()
            ->andReturn(5);

        $result = $this->queueService->clear($queue);

        $this->assertTrue($result);
    }

    /**
     * 測試獲取失敗任務
     */
    public function test_get_failed_jobs(): void
    {
        $expectedJobs = [
            ['id' => 1, 'queue' => 'default', 'payload' => 'test'],
            ['id' => 2, 'queue' => 'default', 'payload' => 'test2']
        ];

        // 模擬 DB facade
        DB::shouldReceive('table')
            ->once()
            ->with('failed_jobs')
            ->andReturnSelf();

        DB::shouldReceive('get')
            ->once()
            ->andReturn(collect($expectedJobs));

        $result = $this->queueService->getFailedJobs();

        $this->assertEquals($expectedJobs, $result);
    }

    /**
     * 測試佇列推送失敗處理
     */
    public function test_push_job_failure(): void
    {
        $job = new TestJob();
        $queue = 'test_queue';

        // 模擬 Queue facade 拋出異常
        Queue::shouldReceive('connection')
            ->once()
            ->with('default')
            ->andReturnSelf();

        Queue::shouldReceive('push')
            ->once()
            ->with($job, [], $queue)
            ->andThrow(new \Exception('佇列連接失敗'));

        // 模擬 Log facade
        Log::shouldReceive('error')
            ->once()
            ->with('佇列推送失敗', Mockery::type('array'));

        $result = $this->queueService->push($job, $queue);

        $this->assertFalse($result);
    }

    /**
     * 測試延遲推送失敗處理
     */
    public function test_later_job_failure(): void
    {
        $job = new TestJob();
        $queue = 'test_queue';
        $delay = 300;

        // 模擬 Queue facade 拋出異常
        Queue::shouldReceive('connection')
            ->once()
            ->with('default')
            ->andReturnSelf();

        Queue::shouldReceive('later')
            ->once()
            ->with($delay, $job, [], $queue)
            ->andThrow(new \Exception('佇列延遲推送失敗'));

        // 模擬 Log facade
        Log::shouldReceive('error')
            ->once()
            ->with('佇列延遲推送失敗', Mockery::type('array'));

        $result = $this->queueService->later($delay, $job, $queue);

        $this->assertFalse($result);
    }

    /**
     * 測試獲取佇列大小失敗處理
     */
    public function test_get_queue_size_failure(): void
    {
        $queue = 'test_queue';

        // 模擬 Queue facade 拋出異常
        Queue::shouldReceive('connection')
            ->once()
            ->with('default')
            ->andReturnSelf();

        Queue::shouldReceive('size')
            ->once()
            ->with($queue)
            ->andThrow(new \Exception('無法獲取佇列大小'));

        // 模擬 Log facade
        Log::shouldReceive('error')
            ->once()
            ->with('獲取佇列大小失敗', Mockery::type('array'));

        $result = $this->queueService->size($queue);

        $this->assertEquals(0, $result);
    }

    /**
     * 測試清除佇列失敗處理
     */
    public function test_clear_queue_failure(): void
    {
        $queue = 'test_queue';

        // 模擬 DB facade 拋出異常
        DB::shouldReceive('table')
            ->once()
            ->with('jobs')
            ->andReturnSelf();

        DB::shouldReceive('where')
            ->once()
            ->with('queue', $queue)
            ->andReturnSelf();

        DB::shouldReceive('delete')
            ->once()
            ->andThrow(new \Exception('清除佇列失敗'));

        // 模擬 Log facade
        Log::shouldReceive('error')
            ->once()
            ->with('清除佇列失敗', Mockery::type('array'));

        $result = $this->queueService->clear($queue);

        $this->assertFalse($result);
    }

    /**
     * 測試獲取失敗任務失敗處理
     */
    public function test_get_failed_jobs_failure(): void
    {
        // 模擬 DB facade 拋出異常
        DB::shouldReceive('table')
            ->once()
            ->with('failed_jobs')
            ->andReturnSelf();

        DB::shouldReceive('get')
            ->once()
            ->andThrow(new \Exception('獲取失敗任務失敗'));

        // 模擬 Log facade
        Log::shouldReceive('error')
            ->once()
            ->with('獲取失敗任務失敗', Mockery::type('array'));

        $result = $this->queueService->getFailedJobs();

        $this->assertEquals([], $result);
    }

    /**
     * 測試不同佇列連接
     */
    public function test_different_queue_connection(): void
    {
        $queueService = new QueueService('redis');
        $job = new TestJob();

        // 模擬 Queue facade
        Queue::shouldReceive('connection')
            ->once()
            ->with('redis')
            ->andReturnSelf();

        Queue::shouldReceive('push')
            ->once()
            ->with($job, [], 'default')
            ->andReturn(true);

        $result = $queueService->push($job);

        $this->assertTrue($result);
    }

    /**
     * 測試佇列操作效能
     */
    public function test_queue_performance(): void
    {
        $job = new TestJob();

        // 模擬 Queue facade
        Queue::shouldReceive('connection')
            ->once()
            ->with('default')
            ->andReturnSelf();

        Queue::shouldReceive('push')
            ->once()
            ->with($job, [], 'default')
            ->andReturn(true);

        // 測試推送效能
        $startTime = microtime(true);
        $this->queueService->push($job);
        $pushTime = microtime(true) - $startTime;

        // 驗證效能在合理範圍內（小於 100ms）
        $this->assertLessThan(0.1, $pushTime);
    }

    /**
     * 測試批次任務操作
     */
    public function test_batch_job_operations(): void
    {
        $jobs = [
            new TestJob(),
            new TestJob(),
            new TestJob()
        ];

        // 模擬 Queue facade
        Queue::shouldReceive('connection')
            ->times(3)
            ->with('default')
            ->andReturnSelf();

        Queue::shouldReceive('push')
            ->times(3)
            ->andReturn(true);

        // 測試批次推送
        foreach ($jobs as $job) {
            $result = $this->queueService->push($job);
            $this->assertTrue($result);
        }
    }
}

/**
 * 測試任務類別
 */
class TestJob
{
    public function handle(): void
    {
        // 測試處理邏輯
    }
}
