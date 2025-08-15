<?php

namespace Modules\UserManagement\Tests\Unit;

use Tests\TestCase;
use Modules\UserManagement\Domain\Entities\User;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\Password;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\Shared\Domain\Enums\UserStatus;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 用戶實體單元測試
 */
class UserTest extends TestCase
{
    /**
     * 測試創建用戶
     */
    public function test_can_create_user(): void
    {
        $email = new Email('test@example.com');
        $password = Password::fromPlainText('Password123!');
        $roleId = new RoleId(1);

        $user = User::create(
            $email,
            $password,
            '測試用戶',
            '0912345678',
            $roleId,
            'avatar.jpg'
        );

        $this->assertNotNull($user);
        $this->assertEquals('test@example.com', $user->getEmail()->toString());
        $this->assertEquals('測試用戶', $user->getName());
        $this->assertEquals('0912345678', $user->getPhone());
        $this->assertEquals(1, $user->getRoleId()->toString());
        $this->assertEquals('avatar.jpg', $user->getAvatar());
        $this->assertEquals(UserStatus::ACTIVE, $user->getStatus());
        $this->assertTrue($user->isActive());
        $this->assertFalse($user->isEmailVerified());
    }

    /**
     * 測試重建用戶
     */
    public function test_can_reconstruct_user(): void
    {
        $id = new UserId(1);
        $email = new Email('test@example.com');
        $password = Password::fromPlainText('Password123!');
        $roleId = new RoleId(1);
        $createdAt = new \DateTimeImmutable('2024-01-01 00:00:00');
        $updatedAt = new \DateTimeImmutable('2024-01-02 00:00:00');

        $user = User::reconstruct(
            $id,
            $email,
            $password,
            '測試用戶',
            '0912345678',
            UserStatus::ACTIVE,
            $roleId,
            'avatar.jpg',
            $createdAt,
            $updatedAt
        );

        $this->assertEquals(1, $user->getId()->toString());
        $this->assertEquals('test@example.com', $user->getEmail()->toString());
        $this->assertEquals('測試用戶', $user->getName());
        $this->assertEquals($createdAt, $user->getCreatedAt());
        $this->assertEquals($updatedAt, $user->getUpdatedAt());
    }

    /**
     * 測試更新用戶資訊
     */
    public function test_can_update_user(): void
    {
        $user = $this->createTestUser();

        $user->update(
            '更新姓名',
            '0987654321',
            'new-avatar.jpg'
        );

        $this->assertEquals('更新姓名', $user->getName());
        $this->assertEquals('0987654321', $user->getPhone());
        $this->assertEquals('new-avatar.jpg', $user->getAvatar());
    }

    /**
     * 測試分配角色
     */
    public function test_can_assign_role(): void
    {
        $user = $this->createTestUser();
        $newRoleId = new RoleId(2);

        $user->assignRole($newRoleId);

        $this->assertEquals(2, $user->getRoleId()->toString());
    }

    /**
     * 測試啟用用戶
     */
    public function test_can_activate_user(): void
    {
        $user = $this->createInactiveUser();

        $user->activate();

        $this->assertEquals(UserStatus::ACTIVE, $user->getStatus());
        $this->assertTrue($user->isActive());
    }

    /**
     * 測試停用用戶
     */
    public function test_can_deactivate_user(): void
    {
        $user = $this->createTestUser();

        $user->deactivate();

        $this->assertEquals(UserStatus::INACTIVE, $user->getStatus());
        $this->assertFalse($user->isActive());
    }

    /**
     * 測試刪除用戶
     */
    public function test_can_delete_user(): void
    {
        $user = $this->createTestUser();

        $user->delete();

        $this->assertEquals(UserStatus::DELETED, $user->getStatus());
    }

    /**
     * 測試永久刪除用戶
     */
    public function test_can_delete_user_permanently(): void
    {
        $user = $this->createTestUser();

        $user->deletePermanently();

        $this->assertEquals(UserStatus::DELETED, $user->getStatus());
    }

    /**
     * 測試無法更新已刪除的用戶
     */
    public function test_cannot_update_deleted_user(): void
    {
        $user = $this->createTestUser();
        $user->delete();

        $this->expectException(InvalidOperationException::class);
        $user->update('新姓名', '0987654321');
    }

    /**
     * 測試無法更新已停用的用戶
     */
    public function test_cannot_update_inactive_user(): void
    {
        $user = $this->createInactiveUser();

        $this->expectException(InvalidOperationException::class);
        $user->update('新姓名', '0987654321');
    }

    /**
     * 測試無法重複啟用已啟用的用戶
     */
    public function test_cannot_activate_already_active_user(): void
    {
        $user = $this->createTestUser();

        $this->expectException(InvalidOperationException::class);
        $user->activate();
    }

    /**
     * 測試無法重複停用已停用的用戶
     */
    public function test_cannot_deactivate_already_inactive_user(): void
    {
        $user = $this->createInactiveUser();

        $this->expectException(InvalidOperationException::class);
        $user->deactivate();
    }

    /**
     * 測試轉換為陣列
     */
    public function test_can_convert_to_array(): void
    {
        $user = $this->createTestUser();
        $array = $user->toArray();

        $this->assertIsArray($array);
        $this->assertEquals('test@example.com', $array['email']);
        $this->assertEquals('測試用戶', $array['name']);
        $this->assertEquals('active', $array['status']);
    }

    /**
     * 創建測試用戶
     */
    private function createTestUser(): User
    {
        return User::create(
            new Email('test@example.com'),
            Password::fromPlainText('Password123!'),
            '測試用戶',
            '0912345678',
            new RoleId(1),
            'avatar.jpg'
        );
    }

    /**
     * 創建停用的測試用戶
     */
    private function createInactiveUser(): User
    {
        $user = $this->createTestUser();
        $user->deactivate();
        return $user;
    }
}
