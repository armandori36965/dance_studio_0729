<?php

namespace Modules\CampusManagement\Tests\Feature;

use Tests\TestCase;
use Modules\CampusManagement\Infrastructure\Models\Campus;
use Modules\UserManagement\Infrastructure\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * 校區控制器功能測試
 */
class CampusControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 創建權限
        $this->createPermissions();
        
        // 創建測試用戶
        $this->user = User::factory()->create();
        
        // 確保用戶有校區管理權限
        $this->user->givePermissionTo([
            'campusmanagement.view',
            'campusmanagement.create',
            'campusmanagement.update',
            'campusmanagement.delete'
        ]);
    }

    /**
     * 創建測試所需的權限
     */
    private function createPermissions(): void
    {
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
    }

    /**
     * 測試顯示校區列表頁面
     */
    public function test_can_view_campus_index_page(): void
    {
        $this->actingAs($this->user);

        $response = $this->get('/campusmanagement/campuses');

        // 驗證回應狀態碼
        $response->assertStatus(200);
    }

    /**
     * 測試校區列表 API 功能
     */
    public function test_campus_index_returns_data(): void
    {
        $this->actingAs($this->user);

        $response = $this->get('/campusmanagement/campuses');

        // 驗證回應包含必要的資料
        $response->assertViewHas('campuses');
        $response->assertViewHas('pagination');
    }

    /**
     * 測試顯示創建校區表單頁面
     */
    public function test_can_view_create_campus_form(): void
    {
        $this->actingAs($this->user);

        $response = $this->get('/campusmanagement/campuses/create');

        $response->assertStatus(200);
        $response->assertViewIs('campusmanagement::campuses.create');
    }

    /**
     * 測試創建校區
     */
    public function test_can_create_campus(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => '校區創建成功'
        ]);

        $this->assertDatabaseHas('campuses', [
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);
    }

    /**
     * 測試創建校區時驗證失敗
     */
    public function test_cannot_create_campus_with_invalid_data(): void
    {
        $this->actingAs($this->user);

        $invalidData = [
            'name' => '', // 空名稱
            'address' => '台北市信義區信義路五段7號',
            'phone' => 'invalid-phone', // 無效電話
            'email' => 'invalid-email', // 無效Email
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $invalidData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'phone', 'email']);
    }

    /**
     * 測試顯示校區詳情頁面
     */
    public function test_can_view_campus_show_page(): void
    {
        $this->actingAs($this->user);

        $campus = Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);

        $response = $this->get("/campusmanagement/campuses/{$campus->id}");

        $response->assertStatus(200);
        $response->assertViewIs('campusmanagement::campuses.show');
        $response->assertViewHas('campus');
    }

    /**
     * 測試顯示編輯校區表單頁面
     */
    public function test_can_view_edit_campus_form(): void
    {
        $this->actingAs($this->user);

        $campus = Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);

        $response = $this->get("/campusmanagement/campuses/{$campus->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('campusmanagement::campuses.edit');
        $response->assertViewHas('campus');
    }

    /**
     * 測試更新校區
     */
    public function test_can_update_campus(): void
    {
        $this->actingAs($this->user);

        $campus = Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);

        $updateData = [
            'name' => '台北東區校區',
            'address' => '台北市大安區忠孝東路四段1號',
            'phone' => '0223456788',
            'email' => 'taipei-east@dance.com',
            'description' => '台北東區分校'
        ];

        $response = $this->put("/campusmanagement/campuses/{$campus->id}", $updateData);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => '校區更新成功'
        ]);

        $this->assertDatabaseHas('campuses', [
            'id' => $campus->id,
            'name' => '台北東區校區',
            'address' => '台北市大安區忠孝東路四段1號',
            'phone' => '0223456788',
            'email' => 'taipei-east@dance.com',
            'description' => '台北東區分校'
        ]);
    }

    /**
     * 測試刪除校區
     */
    public function test_can_delete_campus(): void
    {
        $this->actingAs($this->user);

        $campus = Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);

        $response = $this->delete("/campusmanagement/campuses/{$campus->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => '校區刪除成功'
        ]);

        $this->assertDatabaseMissing('campuses', [
            'id' => $campus->id
        ]);
    }

    /**
     * 測試啟用校區
     */
    public function test_can_activate_campus(): void
    {
        $this->actingAs($this->user);

        $campus = Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'inactive'
        ]);

        $response = $this->post("/campusmanagement/campuses/{$campus->id}/activate");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => '校區啟用成功'
        ]);

        $this->assertDatabaseHas('campuses', [
            'id' => $campus->id,
            'status' => 'active'
        ]);
    }

    /**
     * 測試停用校區
     */
    public function test_can_deactivate_campus(): void
    {
        $this->actingAs($this->user);

        $campus = Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);

        $response = $this->post("/campusmanagement/campuses/{$campus->id}/deactivate");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => '校區停用成功'
        ]);

        $this->assertDatabaseHas('campuses', [
            'id' => $campus->id,
            'status' => 'inactive'
        ]);
    }

    /**
     * 測試未認證用戶無法訪問
     */
    public function test_unauthenticated_user_cannot_access(): void
    {
        $response = $this->get('/campusmanagement/campuses');

        $response->assertRedirect('/login');
    }

    /**
     * 測試訪問不存在的校區
     */
    public function test_cannot_access_nonexistent_campus(): void
    {
        $this->actingAs($this->user);

        $response = $this->get('/campusmanagement/campuses/nonexistent-id');

        $response->assertStatus(404);
    }
}
