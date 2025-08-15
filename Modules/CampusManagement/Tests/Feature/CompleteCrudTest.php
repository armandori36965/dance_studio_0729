<?php

namespace Modules\CampusManagement\Tests\Feature;

use Tests\TestCase;
use Modules\UserManagement\Infrastructure\Models\User;
use Modules\CampusManagement\Infrastructure\Models\Campus;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * 完整CRUD操作測試
 * 測試校區管理的所有基本操作
 */
class CompleteCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Campus $campus;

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

        // 創建測試校區
        $this->campus = Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);
    }

    /**
     * 測試完整的CRUD流程
     */
    public function test_complete_crud_workflow(): void
    {
        $this->actingAs($this->user);

        // 1. CREATE - 創建新校區
        $newCampusData = [
            'name' => '新竹校區',
            'address' => '新竹市東區光復路二段101號',
            'phone' => '035712345',
            'email' => 'hsinchu@dance.com',
            'description' => '新竹分校'
        ];

        $createResponse = $this->post('/campusmanagement/campuses', $newCampusData);
        $createResponse->assertStatus(200);
        $createResponse->assertJson([
            'success' => true,
            'message' => '校區創建成功'
        ]);

        // 驗證資料庫中有新記錄
        $this->assertDatabaseHas('campuses', [
            'name' => '新竹校區',
            'email' => 'hsinchu@dance.com'
        ]);

        // 獲取新創建的校區ID
        $newCampus = Campus::where('name', '新竹校區')->first();
        $this->assertNotNull($newCampus);

        // 2. READ - 讀取校區列表
        $indexResponse = $this->get('/campusmanagement/campuses');
        $indexResponse->assertStatus(200);
        $indexResponse->assertViewHas('campuses');

        // 3. READ - 讀取單個校區詳情
        $showResponse = $this->get("/campusmanagement/campuses/{$newCampus->id}");
        $showResponse->assertStatus(200);
        $showResponse->assertViewHas('campus');

        // 4. READ - 讀取編輯表單
        $editResponse = $this->get("/campusmanagement/campuses/{$newCampus->id}/edit");
        $editResponse->assertStatus(200);
        $editResponse->assertViewHas('campus');

        // 5. UPDATE - 更新校區
        $updateData = [
            'name' => '新竹東區校區',
            'address' => '新竹市東區光復路二段102號',
            'phone' => '035712346',
            'email' => 'hsinchu-east@dance.com',
            'description' => '新竹東區分校'
        ];

        $updateResponse = $this->put("/campusmanagement/campuses/{$newCampus->id}", $updateData);
        $updateResponse->assertStatus(200);
        $updateResponse->assertJson([
            'success' => true,
            'message' => '校區更新成功'
        ]);

        // 驗證資料庫中的記錄已更新
        $this->assertDatabaseHas('campuses', [
            'id' => $newCampus->id,
            'name' => '新竹東區校區',
            'email' => 'hsinchu-east@dance.com'
        ]);

        // 6. DELETE - 刪除校區
        $deleteResponse = $this->delete("/campusmanagement/campuses/{$newCampus->id}");
        $deleteResponse->assertStatus(200);
        $deleteResponse->assertJson([
            'success' => true,
            'message' => '校區刪除成功'
        ]);

        // 驗證資料庫中的記錄已被刪除
        $this->assertDatabaseMissing('campuses', [
            'id' => $newCampus->id
        ]);
    }

    /**
     * 測試校區狀態管理
     */
    public function test_campus_status_management(): void
    {
        $this->actingAs($this->user);

        // 測試啟用校區
        $activateResponse = $this->post("/campusmanagement/campuses/{$this->campus->id}/activate");
        $activateResponse->assertStatus(200);
        $activateResponse->assertJson([
            'success' => true,
            'message' => '校區啟用成功'
        ]);

        $this->assertDatabaseHas('campuses', [
            'id' => $this->campus->id,
            'status' => 'active'
        ]);

        // 測試停用校區
        $deactivateResponse = $this->post("/campusmanagement/campuses/{$this->campus->id}/deactivate");
        $deactivateResponse->assertStatus(200);
        $deactivateResponse->assertJson([
            'success' => true,
            'message' => '校區停用成功'
        ]);

        $this->assertDatabaseHas('campuses', [
            'id' => $this->campus->id,
            'status' => 'inactive'
        ]);
    }

    /**
     * 測試批量操作
     */
    public function test_bulk_operations(): void
    {
        $this->actingAs($this->user);

        // 創建多個校區
        $campuses = [];
        for ($i = 0; $i < 5; $i++) {
            $campusData = [
                'name' => "批量測試校區{$i}",
                'address' => "批量測試地址{$i}",
                'phone' => '0223456789',
                'email' => "bulk{$i}@dance.com",
                'description' => "批量測試描述{$i}"
            ];

            $response = $this->post('/campusmanagement/campuses', $campusData);
            $response->assertStatus(200);

            $campus = Campus::where('name', "批量測試校區{$i}")->first();
            $campuses[] = $campus;
        }

        // 驗證所有校區都被創建
        $this->assertEquals(6, Campus::count()); // 5個新校區 + 1個原始校區

        // 批量啟用所有校區
        foreach ($campuses as $campus) {
            $response = $this->post("/campusmanagement/campuses/{$campus->id}/activate");
            $response->assertStatus(200);
        }

        // 驗證所有校區都是活躍狀態
        foreach ($campuses as $campus) {
            $this->assertDatabaseHas('campuses', [
                'id' => $campus->id,
                'status' => 'active'
            ]);
        }
    }

    /**
     * 測試搜尋和篩選功能
     */
    public function test_search_and_filter(): void
    {
        $this->actingAs($this->user);

        // 創建不同狀態的校區
        $activeCampus = Campus::create([
            'id' => '11111111-1111-1111-1111-111111111111',
            'name' => '活躍校區',
            'address' => '台北市信義區',
            'phone' => '0223456789',
            'email' => 'active@dance.com',
            'status' => 'active'
        ]);

        $inactiveCampus = Campus::create([
            'id' => '22222222-2222-2222-2222-222222222222',
            'name' => '停用校區',
            'address' => '台北市大安區',
            'phone' => '0223456788',
            'email' => 'inactive@dance.com',
            'status' => 'inactive'
        ]);

        // 測試按狀態篩選
        $activeResponse = $this->get('/campusmanagement/campuses?status=active');
        $activeResponse->assertStatus(200);

        $inactiveResponse = $this->get('/campusmanagement/campuses?status=inactive');
        $inactiveResponse->assertStatus(200);

        // 測試分頁
        $paginatedResponse = $this->get('/campusmanagement/campuses?page=1&per_page=2');
        $paginatedResponse->assertStatus(200);
    }

    /**
     * 測試資料驗證
     */
    public function test_data_validation(): void
    {
        $this->actingAs($this->user);

        // 測試無效的電話號碼
        $invalidPhoneData = [
            'name' => '測試校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => 'invalid-phone',
            'email' => 'test@dance.com',
            'description' => '測試描述'
        ];

        $response = $this->post('/campusmanagement/campuses', $invalidPhoneData);
        $response->assertStatus(422);

        // 測試無效的Email
        $invalidEmailData = [
            'name' => '測試校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'invalid-email',
            'description' => '測試描述'
        ];

        $response = $this->post('/campusmanagement/campuses', $invalidEmailData);
        $response->assertStatus(422);

        // 測試重複的校區名稱
        $duplicateNameData = [
            'name' => '台北校區', // 與setUp中創建的校區重名
            'address' => '台北市大安區',
            'phone' => '0223456788',
            'email' => 'duplicate@dance.com',
            'description' => '重複名稱測試'
        ];

        $response = $this->post('/campusmanagement/campuses', $duplicateNameData);
        $response->assertStatus(422);
    }

    /**
     * 測試權限控制
     */
    public function test_permission_control(): void
    {
        // 創建沒有權限的用戶
        $unauthorizedUser = User::factory()->create();

        $this->actingAs($unauthorizedUser);

        // 嘗試訪問校區列表
        $response = $this->get('/campusmanagement/campuses');
        $response->assertStatus(403);

        // 嘗試創建校區
        $campusData = [
            'name' => '未授權校區',
            'address' => '台北市信義區',
            'phone' => '0223456789',
            'email' => 'unauthorized@dance.com'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);
        $response->assertStatus(403);
    }

    /**
     * 測試錯誤處理
     */
    public function test_error_handling(): void
    {
        $this->actingAs($this->user);

        // 測試訪問不存在的校區
        $response = $this->get('/campusmanagement/campuses/non-existent-id');
        $response->assertStatus(404);

        // 測試更新不存在的校區
        $updateData = [
            'name' => '更新測試',
            'address' => '台北市信義區',
            'phone' => '0223456789',
            'email' => 'update@dance.com'
        ];

        $response = $this->put('/campusmanagement/campuses/non-existent-id', $updateData);
        $response->assertStatus(422);

        // 測試刪除不存在的校區
        $response = $this->delete('/campusmanagement/campuses/non-existent-id');
        $response->assertStatus(422);
    }
}
