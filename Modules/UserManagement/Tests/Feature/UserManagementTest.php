<?php

namespace Modules\UserManagement\Tests\Feature;

use Tests\TestCase;
use Modules\UserManagement\Application\Commands\CreateUserCommand;
use Modules\UserManagement\Application\Commands\UpdateUserCommand;
use Modules\UserManagement\Application\Commands\DeleteUserCommand;
use Modules\UserManagement\Application\Queries\GetUserQuery;
use Modules\UserManagement\Application\Queries\ListUsersQuery;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\Password;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * 用戶管理功能測試
 */
class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // 運行遷移
        $this->artisan('migrate');
    }

    /**
     * 測試創建用戶
     */
    public function test_can_create_user(): void
    {
        $command = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('Password123!'),
            name: '測試用戶',
            phone: '0912345678',
            roleId: new RoleId('admin'),
            avatar: null
        );

        $user = $this->app->make(\Modules\Shared\Application\CommandBus::class)->dispatch($command);

        $this->assertNotNull($user);
        $this->assertEquals('test@example.com', $user->email->toString());
        $this->assertEquals('測試用戶', $user->name);
    }

    /**
     * 測試更新用戶
     */
    public function test_can_update_user(): void
    {
        // 先創建用戶
        $createCommand = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('Password123!'),
            name: '原始姓名',
            phone: '0912345678',
            roleId: new RoleId('admin'),
            avatar: null
        );

        $user = $this->app->make(\Modules\Shared\Application\CommandBus::class)->dispatch($createCommand);

        // 更新用戶
        $updateCommand = new UpdateUserCommand(
            userId: $user->id,
            name: '更新姓名',
            phone: '0987654321',
            avatar: 'new-avatar.jpg'
        );

        $updatedUser = $this->app->make(\Modules\Shared\Application\CommandBus::class)->dispatch($updateCommand);

        $this->assertEquals('更新姓名', $updatedUser->name);
        $this->assertEquals('0987654321', $updatedUser->phone);
        $this->assertEquals('new-avatar.jpg', $updatedUser->avatar);
    }

    /**
     * 測試刪除用戶
     */
    public function test_can_delete_user(): void
    {
        // 先創建用戶
        $createCommand = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('Password123!'),
            name: '測試用戶',
            phone: '0912345678',
            roleId: new RoleId('admin'),
            avatar: null
        );

        $user = $this->app->make(\Modules\Shared\Application\CommandBus::class)->dispatch($createCommand);

        // 刪除用戶
        $deleteCommand = new DeleteUserCommand(
            userId: $user->id,
            permanent: false
        );

        $this->app->make(\Modules\Shared\Application\CommandBus::class)->dispatch($deleteCommand);

        // 驗證用戶已被刪除
        $query = new GetUserQuery($user->id);
        $deletedUser = $this->app->make(\Modules\Shared\Application\QueryBus::class)->handle($query);

        $this->assertNull($deletedUser);
    }

    /**
     * 測試獲取用戶
     */
    public function test_can_get_user(): void
    {
        // 先創建用戶
        $createCommand = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('Password123!'),
            name: '測試用戶',
            phone: '0912345678',
            roleId: new RoleId('admin'),
            avatar: null
        );

        $createdUser = $this->app->make(\Modules\Shared\Application\CommandBus::class)->dispatch($createCommand);

        // 獲取用戶
        $query = new GetUserQuery($createdUser->id);
        $user = $this->app->make(\Modules\Shared\Application\QueryBus::class)->handle($query);

        $this->assertNotNull($user);
        $this->assertEquals('test@example.com', $user->email->toString());
        $this->assertEquals('測試用戶', $user->name);
    }

    /**
     * 測試列出用戶
     */
    public function test_can_list_users(): void
    {
        // 創建多個用戶
        for ($i = 1; $i <= 3; $i++) {
            $createCommand = new CreateUserCommand(
                email: new Email("test{$i}@example.com"),
                password: Password::fromPlainText('Password123!'),
                name: "測試用戶{$i}",
                phone: "091234567{$i}",
                roleId: new RoleId('admin'),
                avatar: null
            );

            $this->app->make(\Modules\Shared\Application\CommandBus::class)->dispatch($createCommand);
        }

        // 列出用戶
        $query = new ListUsersQuery(limit: 10, offset: 0);
        $users = $this->app->make(\Modules\Shared\Application\QueryBus::class)->handle($query);

        $this->assertCount(3, $users);
        $this->assertEquals('test1@example.com', $users[0]->email->toString());
        $this->assertEquals('test2@example.com', $users[1]->email->toString());
        $this->assertEquals('test3@example.com', $users[2]->email->toString());
    }

    /**
     * 測試 Email 重複檢查
     */
    public function test_cannot_create_user_with_duplicate_email(): void
    {
        // 創建第一個用戶
        $createCommand1 = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('Password123!'),
            name: '測試用戶1',
            phone: '0912345678',
            roleId: new RoleId('admin'),
            avatar: null
        );

        $this->app->make(\Modules\Shared\Application\CommandBus::class)->dispatch($createCommand1);

        // 嘗試創建相同 Email 的用戶
        $createCommand2 = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('Password456!'),
            name: '測試用戶2',
            phone: '0987654321',
            roleId: new RoleId('teacher'),
            avatar: null
        );

        $this->expectException(\Modules\Shared\Domain\Exceptions\BusinessRuleViolationException::class);
        $this->app->make(\Modules\Shared\Application\CommandBus::class)->dispatch($createCommand2);
    }
}
