<?php

namespace Modules\CampusManagement\Tests\Unit\Application\CommandHandlers;

use Tests\TestCase;
use Modules\CampusManagement\Application\Commands\DeleteCampusCommand;
use Modules\CampusManagement\Application\CommandHandlers\DeleteCampusCommandHandler;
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
 * 刪除校區命令處理器單元測試
 */
class DeleteCampusCommandHandlerTest extends TestCase
{
    use RefreshDatabase;

    private DeleteCampusCommandHandler $handler;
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
        $this->handler = new DeleteCampusCommandHandler(
            $this->campusRepository,
            $this->eventBus,
            $this->permissionService
        );
        
        // 創建測試校區
        $this->campus = Campus::create(
            new CampusName('測試校區'),
            new Address('測試地址'),
            new PhoneNumber('0223456789'),
            new Email('test@test.com'),
            '測試描述'
        );
    }

    /**
     * 測試成功刪除校區
     */
    public function test_can_delete_campus_successfully(): void
    {
        // 準備測試資料
        $campusId = CampusId::generate();
        $command = new DeleteCampusCommand($campusId);
        
        // 設定權限檢查
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.delete');
        
        // 設定儲存庫行為
        $this->campusRepository
            ->expects($this->once())
            ->method('findById')
            ->with($campusId)
            ->willReturn($this->campus);
        
        $this->campusRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->campus);
        
        // 設定事件總線行為
        $this->eventBus
            ->expects($this->once())
            ->method('dispatch');
        
        // 執行測試
        $this->handler->handle($command);
        
        // 驗證校區已被標記為刪除
        $this->assertEquals('deleted', $this->campus->status());
    }

    /**
     * 測試無權限刪除校區
     */
    public function test_cannot_delete_campus_without_permission(): void
    {
        // 準備測試資料
        $command = new DeleteCampusCommand(CampusId::generate());
        
        // 設定權限檢查失敗
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.delete')
            ->willThrowException(new AuthorizationException('無權刪除校區'));
        
        // 驗證拋出例外
        $this->expectException(AuthorizationException::class);
        $this->expectExceptionMessage('無權刪除校區');
        
        $this->handler->handle($command);
    }

    /**
     * 測試刪除不存在的校區
     */
    public function test_cannot_delete_nonexistent_campus(): void
    {
        // 準備測試資料
        $campusId = CampusId::generate();
        $command = new DeleteCampusCommand($campusId);
        
        // 設定權限檢查
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.delete');
        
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
     * 測試刪除校區時事件分派
     */
    public function test_delete_campus_dispatches_events(): void
    {
        // 準備測試資料
        $campusId = CampusId::generate();
        $command = new DeleteCampusCommand($campusId);
        
        // 設定權限檢查
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.delete');
        
        // 設定儲存庫行為
        $this->campusRepository
            ->expects($this->once())
            ->method('findById')
            ->with($campusId)
            ->willReturn($this->campus);
        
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
