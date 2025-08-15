<?php

namespace Modules\CourseManagement\Tests\Performance;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\UserManagement\Infrastructure\Models\User;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;

/**
 * 課程管理性能測試
 */
class CoursePerformanceTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /**
     * 測試大量課程創建性能
     */
    public function test_bulk_course_creation_performance(): void
    {
        $startTime = microtime(true);
        
        // 創建100個課程
        for ($i = 0; $i < 100; $i++) {
            $courseData = [
                'name' => "測試課程 {$i}",
                'description' => "這是第 {$i} 個測試課程",
                'teacher_id' => 1,
                'campus_id' => 1,
                'max_students' => 20,
                'price' => 1500.00,
                'duration_minutes' => 90,
                'level' => 'beginner'
            ];

            $response = $this->postJson(route('coursemanagement.courses.store'), $courseData);
            $response->assertStatus(201);
        }
        
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        
        // 確保100個課程的創建時間在合理範圍內（例如5秒內）
        $this->assertLessThan(5.0, $executionTime, "創建100個課程耗時 {$executionTime} 秒，超過預期");
        
        echo "創建100個課程耗時: {$executionTime} 秒\n";
    }

    /**
     * 測試課程列表查詢性能
     */
    public function test_course_list_query_performance(): void
    {
        // 先創建一些測試課程
        for ($i = 0; $i < 50; $i++) {
            $courseData = [
                'name' => "測試課程 {$i}",
                'description' => "這是第 {$i} 個測試課程",
                'teacher_id' => 1,
                'campus_id' => 1,
                'max_students' => 20,
                'price' => 1500.00,
                'duration_minutes' => 90,
                'level' => 'beginner'
            ];

            $this->postJson(route('coursemanagement.courses.store'), $courseData);
        }

        $startTime = microtime(true);
        
        // 測試查詢性能
        $response = $this->getJson(route('coursemanagement.courses.api.index'));
        
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        
        $response->assertStatus(200);
        
        // 確保查詢時間在合理範圍內（例如1秒內）
        $this->assertLessThan(1.0, $executionTime, "查詢課程列表耗時 {$executionTime} 秒，超過預期");
        
        echo "查詢課程列表耗時: {$executionTime} 秒\n";
    }

    /**
     * 測試課程搜尋性能
     */
    public function test_course_search_performance(): void
    {
        // 先創建一些測試課程
        for ($i = 0; $i < 100; $i++) {
            $courseData = [
                'name' => "測試課程 {$i}",
                'description' => "這是第 {$i} 個測試課程",
                'teacher_id' => 1,
                'campus_id' => 1,
                'max_students' => 20,
                'price' => 1500.00,
                'duration_minutes' => 90,
                'level' => 'beginner'
            ];

            $this->postJson(route('coursemanagement.courses.store'), $courseData);
        }

        $startTime = microtime(true);
        
        // 測試搜尋性能
        $response = $this->getJson(route('coursemanagement.courses.api.index', ['search' => '測試課程']));
        
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        
        $response->assertStatus(200);
        
        // 確保搜尋時間在合理範圍內（例如1秒內）
        $this->assertLessThan(1.0, $executionTime, "搜尋課程耗時 {$executionTime} 秒，超過預期");
        
        echo "搜尋課程耗時: {$executionTime} 秒\n";
    }

    /**
     * 測試課程篩選性能
     */
    public function test_course_filter_performance(): void
    {
        // 先創建一些測試課程
        for ($i = 0; $i < 100; $i++) {
            $level = $i % 4 === 0 ? 'beginner' : ($i % 4 === 1 ? 'intermediate' : ($i % 4 === 2 ? 'advanced' : 'expert'));
            $courseData = [
                'name' => "測試課程 {$i}",
                'description' => "這是第 {$i} 個測試課程",
                'teacher_id' => 1,
                'campus_id' => 1,
                'max_students' => 20,
                'price' => 1500.00,
                'duration_minutes' => 90,
                'level' => $level
            ];

            $this->postJson(route('coursemanagement.courses.store'), $courseData);
        }

        $startTime = microtime(true);
        
        // 測試篩選性能
        $response = $this->getJson(route('coursemanagement.courses.api.index', ['level' => 'beginner']));
        
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        
        $response->assertStatus(200);
        
        // 確保篩選時間在合理範圍內（例如1秒內）
        $this->assertLessThan(1.0, $executionTime, "篩選課程耗時 {$executionTime} 秒，超過預期");
        
        echo "篩選課程耗時: {$executionTime} 秒\n";
    }

    /**
     * 測試並發課程創建性能
     */
    public function test_concurrent_course_creation_performance(): void
    {
        $startTime = microtime(true);
        
        // 模擬並發請求（這裡使用同步方式，實際應該使用並發測試工具）
        $promises = [];
        for ($i = 0; $i < 10; $i++) {
            $courseData = [
                'name' => "並發測試課程 {$i}",
                'description' => "這是第 {$i} 個並發測試課程",
                'teacher_id' => 1,
                'campus_id' => 1,
                'max_students' => 20,
                'price' => 1500.00,
                'duration_minutes' => 90,
                'level' => 'beginner'
            ];

            $response = $this->postJson(route('coursemanagement.courses.store'), $courseData);
            $response->assertStatus(201);
        }
        
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        
        // 確保並發創建時間在合理範圍內
        $this->assertLessThan(3.0, $executionTime, "並發創建10個課程耗時 {$executionTime} 秒，超過預期");
        
        echo "並發創建10個課程耗時: {$executionTime} 秒\n";
    }

    /**
     * 測試記憶體使用情況
     */
    public function test_memory_usage(): void
    {
        $initialMemory = memory_get_usage(true);
        
        // 創建一些課程
        for ($i = 0; $i < 50; $i++) {
            $courseData = [
                'name' => "記憶體測試課程 {$i}",
                'description' => "這是第 {$i} 個記憶體測試課程",
                'teacher_id' => 1,
                'campus_id' => 1,
                'max_students' => 20,
                'price' => 1500.00,
                'duration_minutes' => 90,
                'level' => 'beginner'
            ];

            $this->postJson(route('coursemanagement.courses.store'), $courseData);
        }
        
        $finalMemory = memory_get_usage(true);
        $memoryUsed = $finalMemory - $initialMemory;
        
        // 確保記憶體使用在合理範圍內（例如50MB內）
        $this->assertLessThan(50 * 1024 * 1024, $memoryUsed, "記憶體使用 {$memoryUsed} bytes，超過預期");
        
        echo "記憶體使用: " . round($memoryUsed / 1024 / 1024, 2) . " MB\n";
    }

    /**
     * 測試資料庫查詢次數
     */
    public function test_database_query_count(): void
    {
        // 啟用查詢日誌
        \Illuminate\Support\Facades\DB::enableQueryLog();
        
        // 創建一個課程
        $courseData = [
            'name' => '查詢測試課程',
            'description' => '這是查詢測試課程',
            'teacher_id' => 1,
            'campus_id' => 1,
            'max_students' => 20,
            'price' => 1500.00,
            'duration_minutes' => 90,
            'level' => 'beginner'
        ];

        $this->postJson(route('coursemanagement.courses.store'), $courseData);
        
        $queries = \Illuminate\Support\Facades\DB::getQueryLog();
        $queryCount = count($queries);
        
        // 確保查詢次數在合理範圍內（例如10次內）
        $this->assertLessThan(10, $queryCount, "創建課程使用了 {$queryCount} 次查詢，超過預期");
        
        echo "創建課程使用了 {$queryCount} 次資料庫查詢\n";
        
        // 清除查詢日誌
        \Illuminate\Support\Facades\DB::disableQueryLog();
    }

    /**
     * 測試錯誤處理性能
     */
    public function test_error_handling_performance(): void
    {
        $startTime = microtime(true);
        
        // 故意發送無效資料
        $invalidData = [
            'name' => '', // 空名稱
            'teacher_id' => 'invalid', // 無效教師ID
            'campus_id' => 'invalid', // 無效校區ID
            'max_students' => 0, // 無效學生數
            'price' => -100, // 負價格
            'duration_minutes' => 10, // 太短時長
            'level' => 'invalid' // 無效等級
        ];

        $response = $this->postJson(route('coursemanagement.courses.store'), $invalidData);
        
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        
        $response->assertStatus(422);
        
        // 確保錯誤處理時間在合理範圍內（例如1秒內）
        $this->assertLessThan(1.0, $executionTime, "錯誤處理耗時 {$executionTime} 秒，超過預期");
        
        echo "錯誤處理耗時: {$executionTime} 秒\n";
    }
}
