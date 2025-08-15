<?php

namespace Modules\Shared\Tests\Unit\Services;

use Tests\TestCase;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Domain\Exceptions\AuthorizationException;
use Modules\Shared\Domain\Constants\PermissionConstants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Modules\UserManagement\Infrastructure\Models\User;

/**
 * 權限服務單元測試
 */
class PermissionServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private PermissionService $permissionService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->permissionService = new PermissionService();
        
        // 確保權限表已創建
        $this->artisan('migrate', ['--path' => 'vendor/spatie/laravel-permission/database/migrations']);
    }

    /**
     * 測試權限檢查（有權限）
     */
    public function test_has_permission_with_permission(): void
    {
        // 模擬有權限的用戶
        $user = $this->createUserWithPermission('user.create');
        
        $this->actingAs($user);
        
        $result = $this->permissionService->hasPermission('user.create');
        
        $this->assertTrue($result);
    }

    /**
     * 測試權限檢查（無權限）
     */
    public function test_has_permission_without_permission(): void
    {
        // 模擬無權限的用戶
        $user = $this->createUserWithoutPermission();
        
        $this->actingAs($user);
        
        $result = $this->permissionService->hasPermission('usermanagement.create');
        $this->assertFalse($result);
    }

    /**
     * 測試角色檢查（有角色）
     */
    public function test_has_role_with_role(): void
    {
        // 模擬有角色的用戶
        $user = $this->createUserWithRole('admin');
        
        $this->actingAs($user);
        
        $result = $this->permissionService->hasRole('admin');
        
        $this->assertTrue($result);
    }

    /**
     * 測試角色檢查（無角色）
     */
    public function test_has_role_without_role(): void
    {
        // 模擬無角色的用戶
        $user = $this->createUserWithoutRole();
        
        $this->actingAs($user);
        
        $result = $this->permissionService->hasRole('admin');
        
        $this->assertFalse($result);
    }

    /**
     * 測試校區權限檢查（有權限）
     */
    public function test_has_campus_permission_with_permission(): void
    {
        // 模擬有校區權限的用戶
        $user = $this->createUserWithCampusPermission('campus-1');
        
        $this->actingAs($user);
        
        $result = $this->permissionService->hasCampusPermission('campus-1');
        
        $this->assertTrue($result);
    }

    /**
     * 測試校區權限檢查（無權限）
     */
    public function test_has_campus_permission_without_permission(): void
    {
        // 模擬無校區權限的用戶
        $user = $this->createUserWithoutCampusPermission();
        
        $this->actingAs($user);
        
        $result = $this->permissionService->hasCampusPermission('campus-1');
        $this->assertFalse($result);
    }

    /**
     * 測試權限檢查拋出異常
     */
    public function test_check_permission_throws_exception(): void
    {
        $this->expectException(AuthorizationException::class);
        
        // 模擬無權限的用戶
        $user = $this->createUserWithoutPermission();
        
        $this->actingAs($user);
        
        $this->permissionService->checkPermission('usermanagement.create');
    }

    /**
     * 測試權限檢查不拋出異常
     */
    public function test_check_permission_does_not_throw_exception(): void
    {
        // 模擬有權限的用戶
        $user = $this->createUserWithPermission('user.create');
        
        $this->actingAs($user);
        
        // 不應該拋出異常
        $this->permissionService->checkPermission('user.create');
        
        $this->assertTrue(true); // 如果沒有拋出異常，測試通過
    }

    /**
     * 測試多個權限檢查
     */
    public function test_multiple_permissions_check(): void
    {
        // 模擬有多個權限的用戶
        $user = $this->createUserWithPermissions(['user.create', 'user.update', 'user.view']);
        
        $this->actingAs($user);
        
        $permissions = ['user.create', 'user.update', 'user.view'];
        
        foreach ($permissions as $permission) {
            $this->assertTrue($this->permissionService->hasPermission($permission));
        }
    }

    /**
     * 測試多個角色檢查
     */
    public function test_multiple_roles_check(): void
    {
        // 模擬有多個角色的用戶
        $user = $this->createUserWithRoles(['admin', 'teacher']);
        
        $this->actingAs($user);
        
        $roles = ['admin', 'teacher'];
        
        foreach ($roles as $role) {
            $this->assertTrue($this->permissionService->hasRole($role));
        }
    }

    /**
     * 測試多個校區權限檢查
     */
    public function test_multiple_campus_permissions_check(): void
    {
        // 模擬有多個校區權限的用戶
        $user = $this->createUserWithCampusPermissions(['campus-1', 'campus-2']);
        
        $this->actingAs($user);
        
        $campuses = ['campus-1', 'campus-2'];
        
        foreach ($campuses as $campus) {
            $this->assertTrue($this->permissionService->hasCampusPermission($campus));
        }
    }

    /**
     * 測試未認證用戶
     */
    public function test_unauthenticated_user(): void
    {
        $this->assertFalse($this->permissionService->hasPermission('user.create'));
        $this->assertFalse($this->permissionService->hasRole('admin'));
        $this->assertFalse($this->permissionService->hasCampusPermission('campus-1'));
    }

    /**
     * 創建有權限的用戶
     */
    private function createUserWithPermission(string $permission): User
    {
        $user = User::factory()->create();
        
        // 使用 Spatie Permission 創建權限
        $permissionModel = \Spatie\Permission\Models\Permission::firstOrCreate(
            ['name' => $permission],
            ['guard_name' => 'web']
        );
        
        // 創建角色並分配權限
        $role = \Spatie\Permission\Models\Role::firstOrCreate(
            ['name' => 'test_role'],
            ['guard_name' => 'web']
        );
        
        $role->givePermissionTo($permissionModel);
        $user->assignRole($role);
        
        return $user;
    }

    /**
     * 創建無權限的用戶
     */
    private function createUserWithoutPermission(): User
    {
        return User::factory()->create();
    }

    /**
     * 創建有角色的用戶
     */
    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();
        
        // 使用 Spatie Permission 創建角色
        $roleModel = \Spatie\Permission\Models\Role::firstOrCreate(
            ['name' => $role],
            ['guard_name' => 'web']
        );
        
        $user->assignRole($roleModel);
        
        return $user;
    }

    /**
     * 創建無角色的用戶
     */
    private function createUserWithoutRole(): User
    {
        return User::factory()->create();
    }

    /**
     * 創建有校區權限的用戶
     */
    private function createUserWithCampusPermission(string $campusId): User
    {
        $user = User::factory()->create();
        
        // 分配校區管理權限
        $permission = \Spatie\Permission\Models\Permission::firstOrCreate(
            ['name' => 'campusmanagement.create'],
            ['guard_name' => 'web']
        );
        
        $role = \Spatie\Permission\Models\Role::firstOrCreate(
            ['name' => 'campus_role'],
            ['guard_name' => 'web']
        );
        
        $role->givePermissionTo($permission);
        $user->assignRole($role);
        
        return $user;
    }

    /**
     * 創建無校區權限的用戶
     */
    private function createUserWithoutCampusPermission(): User
    {
        $user = User::factory()->create();
        
        // 確保用戶沒有任何權限
        $user->syncRoles([]);
        
        return $user;
    }

    /**
     * 創建有多個權限的用戶
     */
    private function createUserWithPermissions(array $permissions): User
    {
        $user = User::factory()->create();
        
        // 創建角色並分配多個權限
        $role = \Spatie\Permission\Models\Role::firstOrCreate(
            ['name' => 'test_multi_role'],
            ['guard_name' => 'web']
        );
        
        foreach ($permissions as $permission) {
            $permissionModel = \Spatie\Permission\Models\Permission::firstOrCreate(
                ['name' => $permission],
                ['guard_name' => 'web']
            );
            $role->givePermissionTo($permissionModel);
        }
        
        $user->assignRole($role);
        
        return $user;
    }

    /**
     * 創建有多個角色的用戶
     */
    private function createUserWithRoles(array $roles): User
    {
        $user = User::factory()->create();
        
        // 分配多個角色給用戶
        foreach ($roles as $roleName) {
            $roleModel = \Spatie\Permission\Models\Role::firstOrCreate(
                ['name' => $roleName],
                ['guard_name' => 'web']
            );
            $user->assignRole($roleModel);
        }
        
        return $user;
    }

    /**
     * 創建有多個校區權限的用戶
     */
    private function createUserWithCampusPermissions(array $campusIds): User
    {
        $user = User::factory()->create();
        
        // 分配校區管理權限
        $permission = \Spatie\Permission\Models\Permission::firstOrCreate(
            ['name' => 'campusmanagement.create'],
            ['guard_name' => 'web']
        );
        
        $role = \Spatie\Permission\Models\Role::firstOrCreate(
            ['name' => 'multi_campus_role'],
            ['guard_name' => 'web']
        );
        
        $role->givePermissionTo($permission);
        $user->assignRole($role);
        
        return $user;
    }
}
