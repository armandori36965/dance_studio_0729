<?php

namespace Modules\CampusManagement\Tests\Feature\Application\CommandHandlers;

use Tests\TestCase;
use Modules\CampusManagement\Application\CommandHandlers\CreateCampusCommandHandler;
use Modules\CampusManagement\Application\Commands\CreateCampusCommand;
use Modules\CampusManagement\Infrastructure\Repositories\EloquentCampusRepository;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Modules\UserManagement\Infrastructure\Models\User;

/**
 * 創建校區命令處理器功能測試
 */
class CreateCampusCommandHandlerTest extends TestCase
{
    use RefreshDatabase;

    private CreateCampusCommandHandler $handler;
    private EloquentCampusRepository $repository;
    private EventBus $eventBus;
    private PermissionService $permissionService;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 創建權限
        Permission::firstOrCreate([
            'name' => 'campusmanagement.create',
            'guard_name' => 'web'
        ]);
        
        // 創建用戶並分配權限
        $this->user = User::factory()->create();
        $this->user->givePermissionTo('campusmanagement.create');
        
        $this->actingAs($this->user);
        
        $this->repository = new EloquentCampusRepository();
        $this->eventBus = app(EventBus::class);
        $this->permissionService = app(PermissionService::class);
        
        $this->handler = new CreateCampusCommandHandler(
            $this->repository,
            $this->eventBus,
            $this->permissionService
        );
    }

    /**
     * 測試成功創建校區
     */
    public function test_can_create_campus_successfully(): void
    {
        $command = new CreateCampusCommand(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com'),
            '台北主要校區'
        );

        $result = $this->handler->handle($command);

        $this->assertNotNull($result);
        $this->assertEquals('台北校區', $result->name);
        $this->assertEquals('台北市信義區信義路五段7號', $result->address);
        $this->assertEquals('0223456789', $result->phone);
        $this->assertEquals('taipei@dance.com', $result->email);
        $this->assertEquals('台北主要校區', $result->description);
        $this->assertEquals('active', $result->status);
    }

    /**
     * 測試創建重名校區會拋出異常
     */
    public function test_throws_exception_when_campus_name_exists(): void
    {
        // 先創建一個校區
        $existingCampus = \Modules\CampusManagement\Infrastructure\Models\Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        $command = new CreateCampusCommand(
            new CampusName('台北校區'), // 重複的名稱
            new Address('台北市大安區忠孝東路四段1號'),
            new PhoneNumber('0223456788'),
            new Email('taipei2@dance.com')
        );

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('校區名稱已存在');

        $this->handler->handle($command);
    }

    /**
     * 測試創建校區時沒有描述
     */
    public function test_can_create_campus_without_description(): void
    {
        $command = new CreateCampusCommand(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com')
        );

        $result = $this->handler->handle($command);

        $this->assertNotNull($result);
        $this->assertEquals('台北校區', $result->name);
        $this->assertNull($result->description);
    }

    /**
     * 測試校區被保存到資料庫
     */
    public function test_campus_is_saved_to_database(): void
    {
        $command = new CreateCampusCommand(
            new CampusName('台北校區'),
            new Address('台北市信義區信義路五段7號'),
            new PhoneNumber('0223456789'),
            new Email('taipei@dance.com'),
            '台北主要校區'
        );

        $result = $this->handler->handle($command);

        // 驗證資料庫中有記錄
        $this->assertDatabaseHas('campuses', [
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區',
            'status' => 'active'
        ]);
    }
}
