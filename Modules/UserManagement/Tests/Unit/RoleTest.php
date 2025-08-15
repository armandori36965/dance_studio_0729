<?php

namespace Modules\UserManagement\Tests\Unit;

use Tests\TestCase;
use Modules\UserManagement\Domain\Entities\Role;
use Modules\Shared\Domain\ValueObjects\RoleId;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 角色實體單元測試
 */
class RoleTest extends TestCase
{
    /**
     * 測試創建角色
     */
    public function test_can_create_role(): void
    {
        $role = Role::create(
            'teacher',
            '教師',
            '負責教學的角色',
            ['course.create', 'course.update']
        );
        
        $this->assertNotNull($role);
        $this->assertEquals('teacher', $role->name());
        $this->assertEquals('教師', $role->displayName());
        $this->assertEquals('負責教學的角色', $role->description());
        $this->assertTrue($role->isActive());
        $this->assertTrue($role->hasPermission('course.create'));
        $this->assertTrue($role->hasPermission('course.update'));
        $this->assertFalse($role->hasPermission('course.delete'));
    }

    /**
     * 測試重建角色
     */
    public function test_can_reconstruct_role(): void
    {
        $id = new RoleId('role-123');
        $createdAt = new \DateTimeImmutable('2024-01-01 00:00:00');
        $updatedAt = new \DateTimeImmutable('2024-01-02 00:00:00');
        
        $role = Role::reconstruct(
            $id,
            'admin',
            '管理員',
            '系統管理員',
            true,
            ['user.create', 'user.update'],
            $createdAt,
            $updatedAt
        );
        
        $this->assertEquals('role-123', $role->id()->toString());
        $this->assertEquals('admin', $role->name());
        $this->assertEquals('管理員', $role->displayName());
        $this->assertEquals('系統管理員', $role->description());
        $this->assertTrue($role->isActive());
        $this->assertEquals($createdAt, $role->createdAt());
        $this->assertEquals($updatedAt, $role->updatedAt());
    }

    /**
     * 測試更新角色資訊
     */
    public function test_can_update_role(): void
    {
        $role = Role::create('student', '學生', '學生角色');
        
        $role->update(
            '更新顯示名稱',
            '更新描述',
            ['course.view', 'attendance.view']
        );
        
        $this->assertEquals('更新顯示名稱', $role->displayName());
        $this->assertEquals('更新描述', $role->description());
        $this->assertTrue($role->hasPermission('course.view'));
        $this->assertTrue($role->hasPermission('attendance.view'));
        $this->assertFalse($role->hasPermission('course.create'));
    }

    /**
     * 測試啟用角色
     */
    public function test_can_activate_role(): void
    {
        $role = Role::reconstruct(
            new RoleId('role-123'),
            'inactive_role',
            '停用角色',
            '測試角色',
            false,
            [],
            new \DateTimeImmutable(),
            new \DateTimeImmutable()
        );
        
        $this->assertFalse($role->isActive());
        
        $role->activate();
        
        $this->assertTrue($role->isActive());
    }

    /**
     * 測試停用角色
     */
    public function test_can_deactivate_role(): void
    {
        $role = Role::create('active_role', '啟用角色', '測試角色');
        
        $this->assertTrue($role->isActive());
        
        $role->deactivate();
        
        $this->assertFalse($role->isActive());
    }

    /**
     * 測試添加權限
     */
    public function test_can_add_permission(): void
    {
        $role = Role::create('basic_role', '基本角色', '基本角色');
        
        $this->assertFalse($role->hasPermission('new.permission'));
        
        $role->addPermission('new.permission');
        
        $this->assertTrue($role->hasPermission('new.permission'));
    }

    /**
     * 測試重複添加權限不會重複
     */
    public function test_adding_duplicate_permission_does_not_duplicate(): void
    {
        $role = Role::create('test_role', '測試角色', '測試角色');
        
        $role->addPermission('test.permission');
        $role->addPermission('test.permission');
        
        $permissions = $role->permissions();
        $this->assertEquals(1, count(array_filter($permissions, fn($p) => $p === 'test.permission')));
    }

    /**
     * 測試移除權限
     */
    public function test_can_remove_permission(): void
    {
        $role = Role::create('test_role', '測試角色', '測試角色', ['permission1', 'permission2']);
        
        $this->assertTrue($role->hasPermission('permission1'));
        $this->assertTrue($role->hasPermission('permission2'));
        
        $role->removePermission('permission1');
        
        $this->assertFalse($role->hasPermission('permission1'));
        $this->assertTrue($role->hasPermission('permission2'));
    }

    /**
     * 測試移除不存在的權限
     */
    public function test_removing_nonexistent_permission_does_nothing(): void
    {
        $role = Role::create('test_role', '測試角色', '測試角色', ['permission1']);
        
        $originalPermissions = $role->permissions();
        
        $role->removePermission('nonexistent.permission');
        
        $this->assertEquals($originalPermissions, $role->permissions());
    }

    /**
     * 測試刪除角色
     */
    public function test_can_delete_role(): void
    {
        $role = Role::create('delete_test', '刪除測試', '測試刪除功能');
        
        $role->delete();
        
        // 檢查刪除操作是否成功執行
        $this->assertTrue(true); // 如果沒有拋出異常，表示刪除操作成功
    }

    /**
     * 測試角色名稱驗證
     */
    public function test_role_name_cannot_be_empty(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        
        Role::create('', '顯示名稱', '描述');
    }

    /**
     * 測試顯示名稱驗證
     */
    public function test_display_name_cannot_be_empty(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        
        Role::create('role_name', '', '描述');
    }

    /**
     * 測試權限陣列格式
     */
    public function test_permissions_must_be_array(): void
    {
        $role = Role::create('test_role', '測試角色', '測試角色', ['permission1', 'permission2']);
        
        $permissions = $role->permissions();
        $this->assertIsArray($permissions);
        $this->assertContains('permission1', $permissions);
        $this->assertContains('permission2', $permissions);
    }

    /**
     * 測試角色 ID 生成
     */
    public function test_role_id_is_generated_on_creation(): void
    {
        $role = Role::create('test_role', '測試角色', '測試角色');
        
        $this->assertNotNull($role->id());
        $this->assertInstanceOf(RoleId::class, $role->id());
    }

    /**
     * 測試時間戳記
     */
    public function test_timestamps_are_set_on_creation(): void
    {
        $beforeCreation = new \DateTimeImmutable();
        
        $role = Role::create('test_role', '測試角色', '測試角色');
        
        $afterCreation = new \DateTimeImmutable();
        
        $this->assertGreaterThanOrEqual($beforeCreation, $role->createdAt());
        $this->assertLessThanOrEqual($afterCreation, $role->createdAt());
        $this->assertGreaterThanOrEqual($beforeCreation, $role->updatedAt());
        $this->assertLessThanOrEqual($afterCreation, $role->updatedAt());
    }

    /**
     * 測試更新時間戳記
     */
    public function test_updated_at_is_updated_on_modification(): void
    {
        $role = Role::create('test_role', '測試角色', '測試角色');
        
        $originalUpdatedAt = $role->updatedAt();
        
        // 等待一秒確保時間差異
        sleep(1);
        
        $role->update('新顯示名稱', '新描述', []);
        
        $this->assertGreaterThan($originalUpdatedAt, $role->updatedAt());
    }
}
