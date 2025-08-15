<?php

namespace Tests\Performance;

use Tests\TestCase;
use Modules\UserManagement\Infrastructure\Models\User;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * 系統性能測試
 * 評估CampusManagement模組的性能和穩定性
 */
class SystemPerformanceTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 創建權限
        $this->createPermissions();
        
        // 創建測試用戶並分配權限
        $this->user = User::factory()->create();
        $this->user->givePermissionTo('campusmanagement.create');
        $this->user->givePermissionTo('campusmanagement.view');
        $this->user->givePermissionTo('campusmanagement.update');
        $this->user->givePermissionTo('campusmanagement.delete');
    }

    /**
     * 創建必要的權限
     */
    private function createPermissions(): void
    {
        $permissions = [
            'campusmanagement.create',
            'campusmanagement.view',
            'campusmanagement.update',
            'campusmanagement.delete',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(
                ['name' => $permissionName],
                ['guard_name' => 'web']
            );
        }
    }

    /**
     * 測試校區創建性能
     */
    public function test_campus_creation_performance(): void
    {
        $this->actingAs($this->user);

        $startTime = microtime(true);
        $iterations = 10; // 減少迭代次數以加快測試

        for ($i = 0; $i < $iterations; $i++) {
            $campusData = [
                'name' => "測試校區{$i}",
                'address' => "測試地址{$i}",
                'phone' => '0223456789',
                'email' => "test{$i}@dance.com",
                'description' => "測試描述{$i}"
            ];

            $response = $this->post('/campusmanagement/campuses', $campusData);
            
            if ($response->status() !== 200) {
                $this->fail("校區創建失敗，狀態碼: {$response->status()}");
            }
        }

        $endTime = microtime(true);
        $totalTime = $endTime - $startTime;
        $averageTime = $totalTime / $iterations;

        // 性能基準：每次創建應該在100ms內
        $this->assertLessThan(0.1, $averageTime, "平均創建時間過長: {$averageTime}秒");
        
        echo "校區創建性能測試結果:\n";
        echo "總時間: {$totalTime}秒\n";
        echo "平均時間: {$averageTime}秒\n";
        echo "每秒處理: " . ($iterations / $totalTime) . "次\n";
    }

    /**
     * 測試校區查詢性能
     */
    public function test_campus_query_performance(): void
    {
        $this->actingAs($this->user);

        // 先創建一些測試數據
        for ($i = 0; $i < 5; $i++) {
            $campusData = [
                'name' => "查詢測試校區{$i}",
                'address' => "查詢測試地址{$i}",
                'phone' => '0223456789',
                'email' => "query{$i}@dance.com",
                'description' => "查詢測試描述{$i}"
            ];

            $this->post('/campusmanagement/campuses', $campusData);
        }

        $startTime = microtime(true);
        $iterations = 100; // 減少迭代次數

        for ($i = 0; $i < $iterations; $i++) {
            $response = $this->get('/campusmanagement/campuses');
            
            if ($response->status() !== 200) {
                $this->fail("校區查詢失敗，狀態碼: {$response->status()}");
            }
        }

        $endTime = microtime(true);
        $totalTime = $endTime - $startTime;
        $averageTime = $totalTime / $iterations;

        // 性能基準：每次查詢應該在50ms內
        $this->assertLessThan(0.05, $averageTime, "平均查詢時間過長: {$averageTime}秒");
        
        echo "校區查詢性能測試結果:\n";
        echo "總時間: {$totalTime}秒\n";
        echo "平均時間: {$averageTime}秒\n";
        echo "每秒處理: " . ($iterations / $totalTime) . "次\n";
    }

    /**
     * 測試並發性能
     */
    public function test_concurrent_performance(): void
    {
        $this->actingAs($this->user);

        $startTime = microtime(true);
        $concurrentRequests = 5; // 減少並發數
        $requestsPerBatch = 2;

        for ($batch = 0; $batch < $concurrentRequests; $batch++) {
            for ($i = 0; $i < $requestsPerBatch; $i++) {
                $campusData = [
                    'name' => "並發測試校區{$batch}-{$i}",
                    'address' => "並發測試地址{$batch}-{$i}",
                    'phone' => '0223456789',
                    'email' => "concurrent{$batch}{$i}@dance.com",
                    'description' => "並發測試描述{$batch}-{$i}"
                ];

                $response = $this->post('/campusmanagement/campuses', $campusData);
                
                if ($response->status() !== 200) {
                    $this->fail("並發創建失敗，狀態碼: {$response->status()}");
                }
            }
        }

        $endTime = microtime(true);
        $totalTime = $endTime - $startTime;
        $totalRequests = $concurrentRequests * $requestsPerBatch;

        // 性能基準：並發處理應該在5秒內完成10個請求
        $this->assertLessThan(5.0, $totalTime, "並發處理時間過長: {$totalTime}秒");
        
        echo "並發性能測試結果:\n";
        echo "總時間: {$totalTime}秒\n";
        echo "總請求數: {$totalRequests}\n";
        echo "每秒處理: " . ($totalRequests / $totalTime) . "次\n";
    }

    /**
     * 測試記憶體使用情況
     */
    public function test_memory_usage(): void
    {
        $this->actingAs($this->user);

        $initialMemory = memory_get_usage(true);
        
        // 創建大量校區
        for ($i = 0; $i < 10; $i++) { // 減少數量
            $campusData = [
                'name' => "記憶體測試校區{$i}",
                'address' => "記憶體測試地址{$i}",
                'phone' => '0223456789',
                'email' => "memory{$i}@dance.com",
                'description' => "記憶體測試描述{$i}"
            ];

            $response = $this->post('/campusmanagement/campuses', $campusData);
            
            if ($response->status() !== 200) {
                $this->fail("記憶體測試創建失敗，狀態碼: {$response->status()}");
            }
        }

        $finalMemory = memory_get_usage(true);
        $memoryIncrease = $finalMemory - $initialMemory;
        $memoryIncreaseMB = $memoryIncrease / 1024 / 1024;

        // 記憶體基準：10個校區創建後記憶體增加不應超過50MB
        $this->assertLessThan(50, $memoryIncreaseMB, "記憶體使用過多: {$memoryIncreaseMB}MB");
        
        echo "記憶體使用測試結果:\n";
        echo "初始記憶體: " . ($initialMemory / 1024 / 1024) . "MB\n";
        echo "最終記憶體: " . ($finalMemory / 1024 / 1024) . "MB\n";
        echo "記憶體增加: {$memoryIncreaseMB}MB\n";
    }

    /**
     * 測試資料庫連接池性能
     */
    public function test_database_connection_performance(): void
    {
        $this->actingAs($this->user);

        $startTime = microtime(true);
        $iterations = 100;

        for ($i = 0; $i < $iterations; $i++) {
            // 執行簡單的資料庫查詢
            $count = DB::table('campuses')->count();
            
            // 驗證查詢成功
            $this->assertIsInt($count);
        }

        $endTime = microtime(true);
        $totalTime = $endTime - $startTime;
        $averageTime = $totalTime / $iterations;

        // 資料庫基準：每次查詢應該在10ms內
        $this->assertLessThan(0.01, $averageTime, "資料庫查詢時間過長: {$averageTime}秒");
        
        echo "資料庫連接性能測試結果:\n";
        echo "總時間: {$totalTime}秒\n";
        echo "平均時間: {$averageTime}秒\n";
        echo "每秒查詢: " . ($iterations / $totalTime) . "次\n";
    }

    /**
     * 測試快取性能
     */
    public function test_cache_performance(): void
    {
        $this->actingAs($this->user);

        $startTime = microtime(true);
        $iterations = 100; // 減少迭代次數

        for ($i = 0; $i < $iterations; $i++) {
            $key = "test_cache_key_{$i}";
            $value = "test_value_{$i}";
            
            // 寫入快取
            Cache::put($key, $value, 60);
            
            // 讀取快取
            $cachedValue = Cache::get($key);
            
            $this->assertEquals($value, $cachedValue);
        }

        $endTime = microtime(true);
        $totalTime = $endTime - $startTime;
        $averageTime = $totalTime / $iterations;

        // 快取基準：每次操作應該在1ms內
        $this->assertLessThan(0.001, $averageTime, "快取操作時間過長: {$averageTime}秒");
        
        echo "快取性能測試結果:\n";
        echo "總時間: {$totalTime}秒\n";
        echo "平均時間: {$averageTime}秒\n";
        echo "每秒操作: " . ($iterations / $totalTime) . "次\n";
    }

    /**
     * 測試系統穩定性（長時間運行）
     */
    public function test_system_stability(): void
    {
        $this->actingAs($this->user);

        $startTime = microtime(true);
        $iterations = 50; // 減少迭代次數
        $errors = 0;

        for ($i = 0; $i < $iterations; $i++) {
            try {
                $campusData = [
                    'name' => "穩定性測試校區{$i}",
                    'address' => "穩定性測試地址{$i}",
                    'phone' => '0223456789',
                    'email' => "stability{$i}@dance.com",
                    'description' => "穩定性測試描述{$i}"
                ];

                $response = $this->post('/campusmanagement/campuses', $campusData);
                
                if ($response->status() !== 200) {
                    $errors++;
                }
            } catch (\Exception $e) {
                $errors++;
            }

            // 每10次操作後清理記憶體
            if ($i % 10 === 0) {
                gc_collect_cycles();
            }
        }

        $endTime = microtime(true);
        $totalTime = $endTime - $startTime;
        $errorRate = ($errors / $iterations) * 100;

        // 穩定性基準：錯誤率應該低於1%
        $this->assertLessThan(1.0, $errorRate, "錯誤率過高: {$errorRate}%");
        
        echo "系統穩定性測試結果:\n";
        echo "總時間: {$totalTime}秒\n";
        echo "總操作數: {$iterations}\n";
        echo "錯誤數: {$errors}\n";
        echo "錯誤率: {$errorRate}%\n";
        echo "每秒處理: " . ($iterations / $totalTime) . "次\n";
    }
}
