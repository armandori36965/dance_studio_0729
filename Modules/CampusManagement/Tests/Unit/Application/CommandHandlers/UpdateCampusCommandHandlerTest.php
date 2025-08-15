<?php

namespace Modules\CampusManagement\Tests\Unit\Application\CommandHandlers;

use Tests\TestCase;
use Modules\CampusManagement\Application\Commands\UpdateCampusCommand;
use Modules\CampusManagement\Application\CommandHandlers\UpdateCampusCommandHandler;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\CampusManagement\Domain\Exceptions\CampusNotFoundException;
use Modules\Shared\Domain\Exceptions\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * 更新校區命令處理器單元測試
 */
class UpdateCampusCommandHandlerTest extends TestCase
{
    use RefreshDatabase;

    private UpdateCampusCommandHandler $handler;
    private CampusRepositoryInterface $campusRepository;
    private EventBus $eventBus;
    private PermissionService $permissionService;
    private Campus $campus;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 創建模擬物件
        $this->campusRepository = $this->createMock(CampusRepositoryInterface::class);
        $this->eventBus = $this->createMock(EventBus::class);
        $this->permissionService = $this->createMock(PermissionService::class);
        
        // 創建處理器
        $this->handler = new UpdateCampusCommandHandler(
            $this->campusRepository,
            $this->eventBus,
            $this->permissionService
        );
        
        // 創建測試校區
        $this->campus = Campus::create(
            new CampusName('原始校區'),
            new Address('原始地址'),
            new PhoneNumber('0223456789'),
            new Email('original@test.com'),
            '原始描述'
        );
    }

    /**
     * 測試成功更新校區
     */
    public function test_can_update_campus_successfully(): void
    {
        // 準備測試資料
        $campusId = CampusId::generate();
        $newName = new CampusName('更新後的校區');
        $newAddress = new Address('更新後的地址');
        $newPhone = new PhoneNumber('0234567890');
        $newEmail = new Email('updated@test.com');
        $newDescription = '更新後的描述';
        
        $command = new UpdateCampusCommand(
            $campusId,
            $newName,
            $newAddress,
            $newPhone,
            $newEmail,
            $newDescription
        );
        
        // 設定權限檢查
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.update');
        
        // 設定儲存庫行為
        $this->campusRepository
            ->expects($this->once())
            ->method('findById')
            ->with($campusId)
            ->willReturn($this->campus);
        
        $this->campusRepository
            ->expects($this->once())
            ->method('existsByName')
            ->with($newName, $campusId)
            ->willReturn(false);
        
        $this->campusRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->campus);
        
        // 設定事件總線行為
        $this->eventBus
            ->expects($this->once())
            ->method('dispatch');
        
        // 執行測試
        $result = $this->handler->handle($command);
        
        // 驗證結果
        $this->assertNotNull($result);
        $this->assertEquals($newName->value(), $result->name);
        $this->assertEquals($newAddress->value(), $result->address);
        $this->assertEquals($newPhone->value(), $result->phone);
        $this->assertEquals($newEmail->value(), $result->email);
        $this->assertEquals($newDescription, $result->description);
    }

    /**
     * 測試無權限更新校區
     */
    public function test_cannot_update_campus_without_permission(): void
    {
        // 準備測試資料
        $command = new UpdateCampusCommand(
            CampusId::generate(),
            new CampusName('測試校區'),
            new Address('測試地址'),
            new PhoneNumber('0223456789'),
            new Email('test@test.com'),
            '測試描述'
        );
        
        // 設定權限檢查失敗
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.update')
            ->willThrowException(new AuthorizationException('無權更新校區'));
        
        // 驗證拋出例外
        $this->expectException(AuthorizationException::class);
        $this->expectExceptionMessage('無權更新校區');
        
        $this->handler->handle($command);
    }

    /**
     * 測試更新不存在的校區
     */
    public function test_cannot_update_nonexistent_campus(): void
    {
        // 準備測試資料
        $campusId = CampusId::generate();
        $command = new UpdateCampusCommand(
            $campusId,
            new CampusName('測試校區'),
            new Address('測試地址'),
            new PhoneNumber('0223456789'),
            new Email('test@test.com'),
            '測試描述'
        );
        
        // 設定權限檢查
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.update');
        
        // 設定儲存庫返回空值
        $this->campusRepository
            ->expects($this->once())
            ->method('findById')
            ->with($campusId)
            ->willReturn(null);
        
        // 驗證拋出例外
        $this->expectException(CampusNotFoundException::class);
        
        $this->handler->handle($command);
    }

    /**
     * 測試更新校區時名稱已存在
     */
    public function test_cannot_update_campus_with_existing_name(): void
    {
        // 準備測試資料
        $campusId = CampusId::generate();
        $existingName = new CampusName('已存在的校區');
        $command = new UpdateCampusCommand(
            $campusId,
            $existingName,
            new Address('測試地址'),
            new PhoneNumber('0223456789'),
            new Email('test@test.com'),
            '測試描述'
        );
        
        // 設定權限檢查
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.update');
        
        // 設定儲存庫行為
        $this->campusRepository
            ->expects($this->once())
            ->method('findById')
            ->with($campusId)
            ->willReturn($this->campus);
        
        $this->campusRepository
            ->expects($this->once())
            ->method('existsByName')
            ->with($existingName, $campusId)
            ->willReturn(true);
        
        // 驗證拋出例外
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('校區名稱已存在');
        
        $this->handler->handle($command);
    }

    /**
     * 測試更新校區時事件分派
     */
    public function test_update_campus_dispatches_events(): void
    {
        // 準備測試資料
        $campusId = CampusId::generate();
        $command = new UpdateCampusCommand(
            $campusId,
            new CampusName('更新後的校區'),
            new Address('更新後的地址'),
            new PhoneNumber('0234567890'),
            new Email('updated@test.com'),
            '更新後的描述'
        );
        
        // 設定權限檢查
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.update');
        
        // 設定儲存庫行為
        $this->campusRepository
            ->expects($this->once())
            ->method('findById')
            ->with($campusId)
            ->willReturn($this->campus);
        
        $this->campusRepository
            ->expects($this->once())
            ->method('existsByName')
            ->willReturn(false);
        
        $this->campusRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->campus);
        
        // 設定事件總線行為
        $this->eventBus
            ->expects($this->once())
            ->method('dispatch')
            ->with($this->isType('array'));
        
        // 執行測試
        $this->handler->handle($command);
    }
}
