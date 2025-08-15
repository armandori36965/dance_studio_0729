<?php

namespace Modules\UserManagement\Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Modules\UserManagement\Application\Commands\CreateUserCommand;
use Modules\UserManagement\Application\Commands\UpdateUserCommand;
use Modules\UserManagement\Application\Commands\DeleteUserCommand;
use Modules\UserManagement\Application\Commands\AssignRoleCommand;
use Modules\UserManagement\Application\Queries\GetUserQuery;
use Modules\UserManagement\Application\Queries\ListUsersQuery;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\Password;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Domain\Enums\UserStatus;

/**
 * 用戶管理功能測試
 */
class UserManagementFeatureTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 運行遷移和填充
        $this->artisan('migrate');
        $this->artisan('db:seed', ['--class' => 'Modules\\Shared\\Database\\Seeders\\SharedDatabaseSeeder']);
        $this->artisan('db:seed', ['--class' => 'Modules\\UserManagement\\Database\\Seeders\\UserManagementDatabaseSeeder']);
    }

    /**
     * 測試創建用戶
     */
    public function test_can_create_user(): void
    {
        $commandBus = app(CommandBus::class);
        
        $command = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('TestPass123!'),
            name: '測試用戶',
            phone: '0912345678',
            roleId: new RoleId('student'),
            avatar: null
        );

        $user = $commandBus->dispatch($command);

        $this->assertNotNull($user);
        $this->assertEquals('test@example.com', $user->email->toString());
        $this->assertEquals('測試用戶', $user->name);
        $this->assertEquals('student', $user->roleId->toString());
        $this->assertEquals(UserStatus::ACTIVE, $user->status);
    }

    /**
     * 測試創建重複 Email 的用戶應該失敗
     */
    public function test_cannot_create_user_with_duplicate_email(): void
    {
        $commandBus = app(CommandBus::class);
        
        // 創建第一個用戶
        $command1 = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('TestPass123!'),
            name: '測試用戶1',
            phone: '0912345678',
            roleId: new RoleId('student'),
            avatar: null
        );
        
        $commandBus->dispatch($command1);

        // 嘗試創建第二個相同 Email 的用戶
        $command2 = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('TestPass456!'),
            name: '測試用戶2',
            phone: '0987654321',
            roleId: new RoleId('teacher'),
            avatar: null
        );

        $this->expectException(\Modules\Shared\Domain\Exceptions\BusinessRuleViolationException::class);
        $commandBus->dispatch($command2);
    }

    /**
     * 測試查詢用戶
     */
    public function test_can_get_user(): void
    {
        $commandBus = app(CommandBus::class);
        $queryBus = app(QueryBus::class);
        
        // 創建用戶
        $createCommand = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('TestPass123!'),
            name: '測試用戶',
            phone: '0912345678',
            roleId: new RoleId('student'),
            avatar: null
        );
        
        $user = $commandBus->dispatch($createCommand);

        // 查詢用戶
        $query = new GetUserQuery($user->id);
        $foundUser = $queryBus->dispatch($query);

        $this->assertNotNull($foundUser);
        $this->assertEquals($user->id->toString(), $foundUser->id->toString());
        $this->assertEquals('test@example.com', $foundUser->email->toString());
    }

    /**
     * 測試更新用戶
     */
    public function test_can_update_user(): void
    {
        $commandBus = app(CommandBus::class);
        
        // 創建用戶
        $createCommand = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('TestPass123!'),
            name: '測試用戶',
            phone: '0912345678',
            roleId: new RoleId('student'),
            avatar: null
        );
        
        $user = $commandBus->dispatch($createCommand);

        // 更新用戶
        $updateCommand = new UpdateUserCommand(
            userId: $user->id,
            name: '更新後的用戶名稱',
            phone: '0987654321',
            avatar: 'new-avatar.jpg'
        );
        
        $updatedUser = $commandBus->dispatch($updateCommand);

        $this->assertEquals('更新後的用戶名稱', $updatedUser->name);
        $this->assertEquals('0987654321', $updatedUser->phone);
        $this->assertEquals('new-avatar.jpg', $updatedUser->avatar);
    }

    /**
     * 測試分配角色
     */
    public function test_can_assign_role(): void
    {
        $commandBus = app(CommandBus::class);
        
        // 創建用戶
        $createCommand = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('TestPass123!'),
            name: '測試用戶',
            phone: '0912345678',
            roleId: new RoleId('student'),
            avatar: null
        );
        
        $user = $commandBus->dispatch($createCommand);

        // 分配新角色
        $assignCommand = new AssignRoleCommand(
            userId: $user->id,
            roleId: new RoleId('teacher')
        );
        
        $updatedUser = $commandBus->dispatch($assignCommand);

        $this->assertEquals('teacher', $updatedUser->roleId->toString());
    }

    /**
     * 測試列出用戶
     */
    public function test_can_list_users(): void
    {
        $commandBus = app(CommandBus::class);
        $queryBus = app(QueryBus::class);
        
        // 創建多個用戶
        for ($i = 1; $i <= 3; $i++) {
            $command = new CreateUserCommand(
                email: new Email("test{$i}@example.com"),
                password: Password::fromPlainText('TestPass123!'),
                name: "測試用戶{$i}",
                phone: "091234567{$i}",
                roleId: new RoleId('student'),
                avatar: null
            );
            
            $commandBus->dispatch($command);
        }

        // 列出所有用戶
        $query = new ListUsersQuery(limit: 10, offset: 0);
        $users = $queryBus->dispatch($query);

        $this->assertCount(3, $users);
    }

    /**
     * 測試按角色查詢用戶
     */
    public function test_can_list_users_by_role(): void
    {
        $commandBus = app(CommandBus::class);
        $queryBus = app(QueryBus::class);
        
        // 創建不同角色的用戶
        $roles = ['student', 'teacher', 'admin'];
        foreach ($roles as $role) {
            $command = new CreateUserCommand(
                email: new Email("test_{$role}@example.com"),
                password: Password::fromPlainText('TestPass123!'),
                name: "測試{$role}",
                phone: '0912345678',
                roleId: new RoleId($role),
                avatar: null
            );
            
            $commandBus->dispatch($command);
        }

        // 查詢學生角色用戶
        $query = new ListUsersQuery(
            limit: 10,
            offset: 0,
            roleId: new RoleId('student')
        );
        $students = $queryBus->dispatch($query);

        $this->assertCount(1, $students);
        $this->assertEquals('student', $students[0]->roleId->toString());
    }

    /**
     * 測試刪除用戶
     */
    public function test_can_delete_user(): void
    {
        $commandBus = app(CommandBus::class);
        $queryBus = app(QueryBus::class);
        
        // 創建用戶
        $createCommand = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('TestPass123!'),
            name: '測試用戶',
            phone: '0912345678',
            roleId: new RoleId('student'),
            avatar: null
        );
        
        $user = $commandBus->dispatch($createCommand);

        // 刪除用戶
        $deleteCommand = new DeleteUserCommand(
            userId: $user->id,
            permanent: false
        );
        
        $commandBus->dispatch($deleteCommand);

        // 驗證用戶已被刪除
        $query = new GetUserQuery($user->id);
        $this->expectException(\Modules\Shared\Domain\Exceptions\EntityNotFoundException::class);
        $queryBus->dispatch($query);
    }

    /**
     * 測試用戶驗證規則
     */
    public function test_user_validation_rules(): void
    {
        $commandBus = app(CommandBus::class);
        
        // 測試無效的 Email 格式
        $this->expectException(\Modules\Shared\Domain\Exceptions\BusinessRuleViolationException::class);
        
        $command = new CreateUserCommand(
            email: new Email('invalid-email'),
            password: Password::fromPlainText('TestPass123!'),
            name: '測試用戶',
            phone: '0912345678',
            roleId: new RoleId('student'),
            avatar: null
        );
        
        $commandBus->dispatch($command);
    }

    /**
     * 測試密碼強度驗證
     */
    public function test_password_strength_validation(): void
    {
        // 測試弱密碼
        $this->expectException(\Modules\Shared\Domain\Exceptions\InvalidOperationException::class);
        
        Password::fromPlainText('weak');
    }

    /**
     * 測試電話號碼格式驗證
     */
    public function test_phone_number_validation(): void
    {
        $commandBus = app(CommandBus::class);
        
        // 測試無效的電話號碼格式
        $this->expectException(\Modules\Shared\Domain\Exceptions\BusinessRuleViolationException::class);
        
        $command = new CreateUserCommand(
            email: new Email('test@example.com'),
            password: Password::fromPlainText('TestPass123!'),
            name: '測試用戶',
            phone: '123456789', // 無效格式
            roleId: new RoleId('student'),
            avatar: null
        );
        
        $commandBus->dispatch($command);
    }
}
