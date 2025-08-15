<?php

namespace Modules\Shared\Tests\Unit\Infrastructure\Services;

use Tests\TestCase;
use Modules\Shared\Infrastructure\Services\ErrorTracker;
use Modules\Shared\Domain\Exceptions\ConcreteDomainException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Mockery;

/**
 * ErrorTracker 單元測試
 */
class ErrorTrackerTest extends TestCase
{
    private ErrorTracker $errorTracker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->errorTracker = new ErrorTracker();
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * 測試記錄一般錯誤
     */
    public function test_log_error(): void
    {
        $exception = new \Exception('測試錯誤訊息');
        $context = ['user_id' => 1, 'action' => 'test_action'];

        // 模擬 Log facade
        Log::shouldReceive('error')
            ->once()
            ->with('系統錯誤', Mockery::type('array'));

        // 模擬 Cache facade
        Cache::shouldReceive('put')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'), Mockery::type('int'));

        $this->errorTracker->logError($exception, $context);
        
        // 驗證錯誤已記錄
        $this->assertTrue(true);
    }

    /**
     * 測試記錄領域異常
     */
    public function test_log_domain_exception(): void
    {
        $exception = new ConcreteDomainException(
            '領域異常訊息',
            'DOMAIN_ERROR',
            ['field' => 'value'],
            400
        );
        $context = ['module' => 'test_module'];

        // 模擬 Log facade
        Log::shouldReceive('warning')
            ->once()
            ->with('領域異常', Mockery::type('array'));

        // 模擬 Cache facade
        Cache::shouldReceive('put')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'), Mockery::type('int'));

        $this->errorTracker->logDomainException($exception, $context);
        
        // 驗證領域異常已記錄
        $this->assertTrue(true);
    }

    /**
     * 測試記錄權限錯誤
     */
    public function test_log_permission_error(): void
    {
        $permission = 'user.create';
        $context = ['user_id' => 1, 'resource' => 'User'];

        // 模擬 Log facade
        Log::shouldReceive('warning')
            ->once()
            ->with('權限錯誤', Mockery::type('array'));

        // 模擬 Cache facade
        Cache::shouldReceive('put')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'), Mockery::type('int'));

        $this->errorTracker->logPermissionError($permission, $context);
        
        // 驗證權限錯誤已記錄
        $this->assertTrue(true);
    }

    /**
     * 測試記錄效能問題
     */
    public function test_log_performance_issue(): void
    {
        $operation = 'database_query';
        $duration = 6.5; // 超過 5 秒閾值
        $context = ['query' => 'SELECT * FROM users'];

        // 模擬 Log facade
        Log::shouldReceive('warning')
            ->once()
            ->with('效能問題', Mockery::type('array'));

        // 模擬 Cache facade
        Cache::shouldReceive('put')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'), Mockery::type('int'));

        $this->errorTracker->logPerformanceIssue($operation, $duration, $context);
        
        // 驗證效能問題已記錄
        $this->assertTrue(true);
    }

    /**
     * 測試記錄效能問題（低於閾值）
     */
    public function test_log_performance_issue_below_threshold(): void
    {
        $operation = 'database_query';
        $duration = 2.0; // 低於 5 秒閾值
        $context = ['query' => 'SELECT * FROM users'];

        // 不應該記錄到日誌
        Log::shouldNotReceive('warning');

        // 不應該儲存到快取
        Cache::shouldNotReceive('put');

        $this->errorTracker->logPerformanceIssue($operation, $duration, $context);
        
        // 驗證低於閾值的效能問題未記錄
        $this->assertTrue(true);
    }

    /**
     * 測試記錄嚴重錯誤
     */
    public function test_log_critical_error(): void
    {
        $exception = new \Error('嚴重系統錯誤');
        $context = ['critical' => true];

        // 模擬 Log facade
        Log::shouldReceive('error')
            ->once()
            ->with('系統錯誤', Mockery::type('array'));

        // 模擬 Cache facade
        Cache::shouldReceive('put')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'), Mockery::type('int'));

        $this->errorTracker->logError($exception, $context);
        
        // 驗證嚴重錯誤已記錄
        $this->assertTrue(true);
    }

    /**
     * 測試已認證用戶的錯誤記錄
     */
    public function test_log_error_with_authenticated_user(): void
    {
        // 模擬已認證用戶
        Auth::shouldReceive('check')->andReturn(true);
        Auth::shouldReceive('id')->andReturn(123);

        $exception = new \Exception('測試錯誤');

        // 模擬 Log facade
        Log::shouldReceive('error')
            ->once()
            ->with('系統錯誤', Mockery::type('array'));

        Cache::shouldReceive('put')->once();

        $this->errorTracker->logError($exception);
        
        // 驗證已認證用戶的錯誤已記錄
        $this->assertTrue(true);
    }

    /**
     * 測試未認證用戶的錯誤記錄
     */
    public function test_log_error_without_authenticated_user(): void
    {
        // 模擬未認證用戶
        Auth::shouldReceive('check')->andReturn(false);

        $exception = new \Exception('測試錯誤');

        // 模擬 Log facade
        Log::shouldReceive('error')
            ->once()
            ->with('系統錯誤', Mockery::type('array'));

        Cache::shouldReceive('put')->once();

        $this->errorTracker->logError($exception);
        
        // 驗證未認證用戶的錯誤已記錄
        $this->assertTrue(true);
    }
}
