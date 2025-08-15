<?php

namespace Modules\Shared\Tests\Feature;

use Tests\TestCase;
use Modules\UserManagement\Infrastructure\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Shared\Domain\Entities\Role;
use Modules\Shared\Domain\Entities\Permission;

/**
 * 認證功能測試
 */
class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 創建基礎角色和權限
        $this->createBasicRolesAndPermissions();
    }

    /**
     * 測試登入成功
     */
    public function test_login_success(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'status' => 'active'
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'user' => [
                        'id',
                        'name',
                        'email'
                    ],
                    'access_token',
                    'token_type',
                    'expires_in'
                ]
            ]);

        $this->assertEquals('success', $response->json('status'));
        $this->assertNotEmpty($response->json('data.access_token'));
    }

    /**
     * 測試登入失敗（錯誤密碼）
     */
    public function test_login_failure_wrong_password(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'status' => 'active'
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'wrongpassword'
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => '提供的憑證不正確。',
                'errors' => [
                    'email' => ['提供的憑證不正確。']
                ]
            ]);
    }

    /**
     * 測試登入失敗（用戶不存在）
     */
    public function test_login_failure_user_not_found(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => '提供的憑證不正確。',
                'errors' => [
                    'email' => ['提供的憑證不正確。']
                ]
            ]);
    }

    /**
     * 測試登出
     */
    public function test_logout(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'status' => 'active'
        ]);

        // 先登入取得 JWT token
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        $token = $loginResponse->json('data.access_token');

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/v1/auth/logout');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => '登出成功'
            ]);
    }

    /**
     * 測試權限檢查（有權限）
     */
    public function test_permission_check_with_permission(): void
    {
        $role = Role::where('name', 'admin')->first();
        if (!$role) {
            $role = Role::create(['name' => 'admin', 'display_name' => '管理員']);
        }
        
        $user = User::create([
            'name' => 'Admin User',
            'role' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'status' => 'active'
        ]);
        
        $permission = Permission::where('name', 'user.create')->first();
        if (!$permission) {
            $permission = Permission::create(['name' => 'user.create', 'display_name' => '創建用戶', 'module' => 'UserManagement']);
        }
        
        // 確保角色有權限
        if (!$role->permissions()->where('permission_id', $permission->id)->exists()) {
            $role->permissions()->attach($permission->id);
        }

        // 先登入取得 JWT token
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'password123'
        ]);

        $token = $loginResponse->json('data.access_token');

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/test/permission/user.create');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => '權限檢查通過'
            ]);
    }

    /**
     * 測試權限檢查（無權限）
     */
    public function test_permission_check_without_permission(): void
    {
        $user = User::create([
            'name' => 'Normal User',
            'email' => 'normal@example.com',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'status' => 'active'
        ]);

        // 先登入取得 JWT token
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'normal@example.com',
            'password' => 'password123'
        ]);

        $token = $loginResponse->json('data.access_token');

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/test/permission/user.create');

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => '權限不足：user.create'
            ]);
    }

    /**
     * 測試角色檢查（有角色）
     */
    public function test_role_check_with_role(): void
    {
        $role = Role::where('name', 'admin')->first();
        if (!$role) {
            $role = Role::create(['name' => 'admin', 'display_name' => '管理員']);
        }
        
        $user = User::create([
            'name' => 'Admin User 2',
            'role' => 'admin',
            'email' => 'admin2@example.com',
            'password' => bcrypt('password123'),
            'status' => 'active'
        ]);

        // 先登入取得 JWT token
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin2@example.com',
            'password' => 'password123'
        ]);

        $token = $loginResponse->json('data.access_token');

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/test/role/admin');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => '角色檢查通過'
            ]);
    }

    /**
     * 測試角色檢查（無角色）
     */
    public function test_role_check_without_role(): void
    {
        $user = User::create([
            'name' => 'Normal User 2',
            'email' => 'user@example.com',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'status' => 'active'
        ]);

        // 先登入取得 JWT token
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'user@example.com',
            'password' => 'password123'
        ]);

        $token = $loginResponse->json('data.access_token');

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/test/role/admin');

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => '需要角色：admin'
            ]);
    }

    /**
     * 創建基礎角色和權限
     */
    private function createBasicRolesAndPermissions(): void
    {
        // 檢查是否已存在，避免重複創建
        if (Role::count() === 0) {
            // 創建角色
            Role::create(['name' => 'super_admin', 'display_name' => '超級管理員']);
            Role::create(['name' => 'admin', 'display_name' => '管理員']);
            Role::create(['name' => 'teacher', 'display_name' => '教師']);
            Role::create(['name' => 'student', 'display_name' => '學生']);
        }

        if (Permission::count() === 0) {
            // 創建權限
            Permission::create(['name' => 'user.create', 'display_name' => '創建用戶', 'module' => 'UserManagement']);
            Permission::create(['name' => 'user.update', 'display_name' => '更新用戶', 'module' => 'UserManagement']);
            Permission::create(['name' => 'user.delete', 'display_name' => '刪除用戶', 'module' => 'UserManagement']);
            Permission::create(['name' => 'user.view', 'display_name' => '查看用戶', 'module' => 'UserManagement']);
            Permission::create(['name' => 'course.create', 'display_name' => '創建課程', 'module' => 'CourseManagement']);
            Permission::create(['name' => 'course.update', 'display_name' => '更新課程', 'module' => 'CourseManagement']);
            Permission::create(['name' => 'course.delete', 'display_name' => '刪除課程', 'module' => 'CourseManagement']);
            Permission::create(['name' => 'course.view', 'display_name' => '查看課程', 'module' => 'CourseManagement']);
        }
    }
}
