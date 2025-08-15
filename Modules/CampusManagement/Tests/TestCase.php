<?php

namespace Modules\CampusManagement\Tests;

use Tests\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * 校區管理模組測試基礎類別
 */
abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $permissions = [
        'campusmanagement.view',
        'campusmanagement.create',
        'campusmanagement.update',
        'campusmanagement.delete',
        'campusmanagement.activate',
        'campusmanagement.deactivate'
    ];

    /**
     * 設置測試環境
     */
    protected function setUp(): void
    {
        parent::setUp();

        // 設置測試資料庫（使用RefreshDatabase trait自動處理）

        // 創建權限和角色
        $this->createPermissionsAndRoles();

        // 創建測試用戶
        $this->user = $this->createTestUser();
    }

    /**
     * 創建權限和角色
     */
    protected function createPermissionsAndRoles(): void
    {
        // 創建權限
        foreach ($this->permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // 創建管理員角色
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        // 分配權限給管理員角色
        $adminRole->givePermissionTo($this->permissions);
    }

    /**
     * 創建測試用戶
     */
    protected function createTestUser(array $attributes = []): \Modules\UserManagement\Infrastructure\Models\User
    {
        $user = \Modules\UserManagement\Infrastructure\Models\User::factory()->create(array_merge([
            'role' => 'admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ], $attributes));

        // 分配管理員角色
        $user->assignRole('admin');

        return $user;
    }

    /**
     * 創建測試校區
     */
    protected function createTestCampus(array $attributes = []): \Modules\CampusManagement\Infrastructure\Models\Campus
    {
        return \Modules\CampusManagement\Infrastructure\Models\Campus::factory()->create(array_merge([
            'name' => '測試校區',
            'address' => '測試地址',
            'phone' => '0223456789',
            'email' => 'test@dance.com',
            'status' => 'active',
        ], $attributes));
    }

    /**
     * 清理測試資料
     */
    protected function tearDown(): void
    {
        // 清理權限和角色
        Permission::whereIn('name', $this->permissions)->delete();
        Role::where('name', 'admin')->delete();

        parent::tearDown();
    }

    /**
     * 模擬權限檢查
     */
    protected function mockPermissionService(): void
    {
        $this->mock(\Modules\Shared\Infrastructure\Security\PermissionService::class, function ($mock) {
            $mock->shouldReceive('checkPermission')->andReturn(true);
            $mock->shouldReceive('hasPermission')->andReturn(true);
            $mock->shouldReceive('hasRole')->andReturn(true);
        });
    }

    /**
     * 模擬事件總線
     */
    protected function mockEventBus(): void
    {
        $this->mock(\Modules\Shared\Infrastructure\Bus\EventBus::class, function ($mock) {
            $mock->shouldReceive('dispatch')->andReturn(null);
        });
    }

    /**
     * 模擬命令總線
     */
    protected function mockCommandBus(): void
    {
        $this->mock(\Modules\Shared\Infrastructure\Bus\CommandBus::class, function ($mock) {
            $mock->shouldReceive('handle')->andReturn(null);
        });
    }

    /**
     * 模擬查詢總線
     */
    protected function mockQueryBus(): void
    {
        $this->mock(\Modules\Shared\Infrastructure\Bus\QueryBus::class, function ($mock) {
            $mock->shouldReceive('handle')->andReturn(null);
        });
    }

    /**
     * 創建無權限用戶
     */
    protected function createUnauthorizedUser(): \Modules\UserManagement\Infrastructure\Models\User
    {
        return \Modules\UserManagement\Infrastructure\Models\User::factory()->create([
            'role' => 'student',
            'email' => 'student@test.com',
            'password' => bcrypt('password'),
        ]);
    }
}
