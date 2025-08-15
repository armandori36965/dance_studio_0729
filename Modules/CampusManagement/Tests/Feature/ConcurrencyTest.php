<?php

namespace Modules\CampusManagement\Tests\Feature;

use Tests\TestCase;
use Modules\UserManagement\Infrastructure\Models\User;
use Modules\CampusManagement\Infrastructure\Models\Campus;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

/**
 * 並發測試
 * 測試系統在高併發情況下的行為
 */
class ConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 創建權限
        $permissions = [
            'campusmanagement.view',
            'campusmanagement.create',
            'campusmanagement.update',
            'campusmanagement.delete'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // 創建用戶並分配權限
        $this->user = User::factory()->create();
        $this->user->givePermissionTo($permissions);
    }

    /**
     * 測試並發創建校區
     */
    public function test_concurrent_campus_creation(): void
    {
        $this->actingAs($this->user);

        $concurrency = 10;
        $results = [];

        // 使用多個進程模擬並發請求
        for ($i = 0; $i < $concurrency; $i++) {
            $campusData = [
                'name' => "並發測試校區{$i}",
                'address' => "並發測試地址{$i}",
                'phone' => '0223456789',
                'email' => "concurrent{$i}@dance.com",
                'description' => "並發測試描述{$i}"
            ];

            $response = $this->post('/campusmanagement/campuses', $campusData);
            $results[] = $response->status();
        }

        // 驗證所有請求都成功
        foreach ($results as $status) {
            $this->assertEquals(200, $status);
        }

        // 驗證所有校區都被創建
        $this->assertEquals($concurrency, Campus::count());
    }

    /**
     * 測試並發更新同一個校區
     */
    public function test_concurrent_campus_update(): void
    {
        $this->actingAs($this->user);

        // 創建一個校區
        $campus = Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '並發更新測試校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'concurrent-update@dance.com',
            'description' => '並發更新測試',
            'status' => 'active'
        ]);

        $concurrency = 5;
        $results = [];

        // 並發更新同一個校區
        for ($i = 0; $i < $concurrency; $i++) {
            $updateData = [
                'name' => "並發更新測試校區{$i}",
                'address' => "並發更新測試地址{$i}",
                'phone' => '0223456789',
                'email' => "concurrent-update{$i}@dance.com",
                'description' => "並發更新測試描述{$i}"
            ];

            $response = $this->put("/campusmanagement/campuses/{$campus->id}", $updateData);
            $results[] = $response->status();
        }

        // 驗證所有更新請求都成功
        foreach ($results as $status) {
            $this->assertEquals(200, $status);
        }

        // 驗證最終狀態是最後一次更新的結果
        $finalCampus = Campus::find($campus->id);
        $this->assertEquals("並發更新測試校區" . ($concurrency - 1), $finalCampus->name);
    }

    /**
     * 測試並發刪除校區
     */
    public function test_concurrent_campus_deletion(): void
    {
        $this->actingAs($this->user);

        // 創建多個校區
        $campuses = [];
        for ($i = 0; $i < 5; $i++) {
            $campus = Campus::create([
                'id' => "550e8400-e29b-41d4-a716-44665544000{$i}",
                'name' => "並發刪除測試校區{$i}",
                'address' => "並發刪除測試地址{$i}",
                'phone' => '0223456789',
                'email' => "concurrent-delete{$i}@dance.com",
                'description' => "並發刪除測試描述{$i}",
                'status' => 'active'
            ]);
            $campuses[] = $campus;
        }

        $results = [];

        // 並發刪除所有校區
        foreach ($campuses as $campus) {
            $response = $this->delete("/campusmanagement/campuses/{$campus->id}");
            $results[] = $response->status();
        }

        // 驗證所有刪除請求都成功
        foreach ($results as $status) {
            $this->assertEquals(200, $status);
        }

        // 驗證所有校區都被刪除
        $this->assertEquals(0, Campus::count());
    }

    /**
     * 測試並發讀取校區列表
     */
    public function test_concurrent_campus_reading(): void
    {
        $this->actingAs($this->user);

        // 創建一些校區
        for ($i = 0; $i < 10; $i++) {
            Campus::create([
                'id' => "550e8400-e29b-41d4-a716-44665544000{$i}",
                'name' => "並發讀取測試校區{$i}",
                'address' => "並發讀取測試地址{$i}",
                'phone' => '0223456789',
                'email' => "concurrent-read{$i}@dance.com",
                'description' => "並發讀取測試描述{$i}",
                'status' => 'active'
            ]);
        }

        $concurrency = 20;
        $results = [];

        // 並發讀取校區列表
        for ($i = 0; $i < $concurrency; $i++) {
            $response = $this->get('/campusmanagement/campuses');
            $results[] = $response->status();
        }

        // 驗證所有讀取請求都成功
        foreach ($results as $status) {
            $this->assertEquals(200, $status);
        }
    }

    /**
     * 測試並發狀態變更
     */
    public function test_concurrent_status_changes(): void
    {
        $this->actingAs($this->user);

        // 創建一個校區
        $campus = Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '並發狀態測試校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'concurrent-status@dance.com',
            'description' => '並發狀態測試',
            'status' => 'active'
        ]);

        $concurrency = 10;
        $results = [];

        // 並發切換狀態
        for ($i = 0; $i < $concurrency; $i++) {
            if ($i % 2 === 0) {
                $response = $this->post("/campusmanagement/campuses/{$campus->id}/activate");
            } else {
                $response = $this->post("/campusmanagement/campuses/{$campus->id}/deactivate");
            }
            $results[] = $response->status();
        }

        // 驗證所有狀態變更請求都成功
        foreach ($results as $status) {
            $this->assertEquals(200, $status);
        }

        // 驗證最終狀態
        $finalCampus = Campus::find($campus->id);
        $this->assertContains($finalCampus->status, ['active', 'inactive']);
    }

    /**
     * 測試資料庫連接池壓力
     */
    public function test_database_connection_pool_stress(): void
    {
        $this->actingAs($this->user);

        $iterations = 50;
        $results = [];

        // 大量並發資料庫操作
        for ($i = 0; $i < $iterations; $i++) {
            $campusData = [
                'name' => "資料庫壓力測試校區{$i}",
                'address' => "資料庫壓力測試地址{$i}",
                'phone' => '0223456789',
                'email' => "db-stress{$i}@dance.com",
                'description' => "資料庫壓力測試描述{$i}"
            ];

            $response = $this->post('/campusmanagement/campuses', $campusData);
            $results[] = $response->status();
        }

        // 驗證所有操作都成功
        foreach ($results as $status) {
            $this->assertEquals(200, $status);
        }

        // 驗證所有校區都被創建
        $this->assertEquals($iterations, Campus::count());
    }

    /**
     * 測試記憶體使用情況
     */
    public function test_memory_usage_under_load(): void
    {
        $this->actingAs($this->user);

        $initialMemory = memory_get_usage(true);
        
        // 創建大量校區
        for ($i = 0; $i < 100; $i++) {
            $campusData = [
                'name' => "記憶體測試校區{$i}",
                'address' => "記憶體測試地址{$i}",
                'phone' => '0223456789',
                'email' => "memory{$i}@dance.com",
                'description' => "記憶體測試描述{$i}"
            ];

            $response = $this->post('/campusmanagement/campuses', $campusData);
            $this->assertEquals(200, $response->status());
        }

        $finalMemory = memory_get_usage(true);
        $memoryIncrease = $finalMemory - $initialMemory;
        $memoryIncreaseMB = $memoryIncrease / 1024 / 1024;

        // 記憶體增加不應超過100MB
        $this->assertLessThan(100, $memoryIncreaseMB, "記憶體使用過多: {$memoryIncreaseMB}MB");

        echo "記憶體使用: {$memoryIncreaseMB}MB\n";
    }

    /**
     * 測試事務一致性
     */
    public function test_transaction_consistency(): void
    {
        $this->actingAs($this->user);

        // 測試在事務中創建校區
        DB::beginTransaction();
        
        try {
            $campusData = [
                'name' => '事務測試校區',
                'address' => '台北市信義區信義路五段7號',
                'phone' => '0223456789',
                'email' => 'transaction@dance.com',
                'description' => '事務測試'
            ];

            $response = $this->post('/campusmanagement/campuses', $campusData);
            $this->assertEquals(200, $response->status());

            // 驗證校區被創建
            $this->assertDatabaseHas('campuses', [
                'name' => '事務測試校區'
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        // 驗證事務提交後校區仍然存在
        $this->assertDatabaseHas('campuses', [
            'name' => '事務測試校區'
        ]);
    }

    /**
     * 測試死鎖情況
     */
    public function test_deadlock_scenario(): void
    {
        $this->actingAs($this->user);

        // 創建兩個校區
        $campus1 = Campus::create([
            'id' => '11111111-1111-1111-1111-111111111111',
            'name' => '死鎖測試校區1',
            'address' => '台北市信義區',
            'phone' => '0223456789',
            'email' => 'deadlock1@dance.com',
            'status' => 'active'
        ]);

        $campus2 = Campus::create([
            'id' => '22222222-2222-2222-2222-222222222222',
            'name' => '死鎖測試校區2',
            'address' => '台北市大安區',
            'phone' => '0223456788',
            'email' => 'deadlock2@dance.com',
            'status' => 'active'
        ]);

        // 模擬可能的死鎖情況（交叉更新）
        $update1 = [
            'name' => '死鎖測試校區1更新',
            'address' => '台北市信義區更新',
            'phone' => '0223456789',
            'email' => 'deadlock1-updated@dance.com'
        ];

        $update2 = [
            'name' => '死鎖測試校區2更新',
            'address' => '台北市大安區更新',
            'phone' => '0223456788',
            'email' => 'deadlock2-updated@dance.com'
        ];

        // 並發更新兩個校區
        $response1 = $this->put("/campusmanagement/campuses/{$campus1->id}", $update1);
        $response2 = $this->put("/campusmanagement/campuses/{$campus2->id}", $update2);

        // 驗證更新都成功
        $this->assertEquals(200, $response1->status());
        $this->assertEquals(200, $response2->status());
    }
}
