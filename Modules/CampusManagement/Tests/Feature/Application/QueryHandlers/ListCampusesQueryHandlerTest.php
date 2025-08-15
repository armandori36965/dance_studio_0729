<?php

namespace Modules\CampusManagement\Tests\Feature\Application\QueryHandlers;

use Tests\TestCase;
use Modules\CampusManagement\Application\Queries\ListCampusesQuery;
use Modules\CampusManagement\Application\QueryHandlers\ListCampusesQueryHandler;
use Modules\CampusManagement\Infrastructure\Repositories\EloquentCampusRepository;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\CampusManagement\Infrastructure\Models\Campus;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * 列出校區查詢處理器功能測試
 */
class ListCampusesQueryHandlerTest extends TestCase
{
    use RefreshDatabase;

    private ListCampusesQueryHandler $handler;
    private EloquentCampusRepository $repository;
    private PermissionService $permissionService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->repository = new EloquentCampusRepository();
        $this->permissionService = $this->createMock(PermissionService::class);
        
        $this->handler = new ListCampusesQueryHandler(
            $this->repository,
            $this->permissionService
        );
    }

    /**
     * 測試列出所有活躍校區
     */
    public function test_can_list_active_campuses(): void
    {
        // 模擬權限檢查通過
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.view');

        // 創建測試資料
        Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440001',
            'name' => '台中校區',
            'address' => '台中市西區精誠路1號',
            'phone' => '0423456789',
            'email' => 'taichung@dance.com',
            'status' => 'active'
        ]);

        Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440002',
            'name' => '高雄校區',
            'address' => '高雄市前金區中正路1號',
            'phone' => '0723456789',
            'email' => 'kaohsiung@dance.com',
            'status' => 'inactive'
        ]);

        $query = new ListCampusesQuery(
            includeDeleted: false,
            status: null,
            page: 1,
            perPage: 15
        );

        $result = $this->handler->handle($query);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('total', $result);
        $this->assertArrayHasKey('page', $result);
        $this->assertArrayHasKey('per_page', $result);
        $this->assertArrayHasKey('total_pages', $result);

        $this->assertEquals(2, $result['total']); // 只有2個活躍校區
        $this->assertEquals(1, $result['page']);
        $this->assertEquals(15, $result['per_page']);
        $this->assertEquals(1, $result['total_pages']);

        $this->assertCount(2, $result['data']);
        $this->assertEquals('台北校區', $result['data'][0]->name);
        $this->assertEquals('台中校區', $result['data'][1]->name);
    }

    /**
     * 測試列出所有校區（包含已刪除）
     */
    public function test_can_list_all_campuses_including_deleted(): void
    {
        // 模擬權限檢查通過
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.view');

        // 創建測試資料
        Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440001',
            'name' => '台中校區',
            'address' => '台中市西區精誠路1號',
            'phone' => '0423456789',
            'email' => 'taichung@dance.com',
            'status' => 'deleted'
        ]);

        $query = new ListCampusesQuery(
            includeDeleted: true,
            status: null,
            page: 1,
            perPage: 15
        );

        $result = $this->handler->handle($query);

        $this->assertEquals(2, $result['total']); // 包含已刪除的校區
        $this->assertCount(2, $result['data']);
    }

    /**
     * 測試根據狀態篩選校區
     */
    public function test_can_filter_campuses_by_status(): void
    {
        // 模擬權限檢查通過
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.view');

        // 創建測試資料
        Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'status' => 'active'
        ]);

        Campus::create([
            'id' => '550e8400-e29b-41d4-a716-446655440001',
            'name' => '台中校區',
            'address' => '台中市西區精誠路1號',
            'phone' => '0423456789',
            'email' => 'taichung@dance.com',
            'status' => 'inactive'
        ]);

        $query = new ListCampusesQuery(
            includeDeleted: false,
            status: 'inactive',
            page: 1,
            perPage: 15
        );

        $result = $this->handler->handle($query);

        $this->assertEquals(1, $result['total']);
        $this->assertCount(1, $result['data']);
        $this->assertEquals('台中校區', $result['data'][0]->name);
    }

    /**
     * 測試分頁功能
     */
    public function test_can_paginate_campuses(): void
    {
        // 模擬權限檢查通過
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.view');

        // 創建多個測試資料
        for ($i = 1; $i <= 25; $i++) {
            Campus::create([
                'id' => "550e8400-e29b-41d4-a716-44665544000{$i}",
                'name' => "校區{$i}",
                'address' => "地址{$i}",
                'phone' => "022345678{$i}",
                'email' => "campus{$i}@dance.com",
                'status' => 'active'
            ]);
        }

        $query = new ListCampusesQuery(
            includeDeleted: false,
            status: null,
            page: 2,
            perPage: 10
        );

        $result = $this->handler->handle($query);

        $this->assertEquals(25, $result['total']);
        $this->assertEquals(2, $result['page']);
        $this->assertEquals(10, $result['per_page']);
        $this->assertEquals(3, $result['total_pages']); // 25個校區，每頁10個，共3頁
        $this->assertCount(10, $result['data']); // 第二頁應該有10個校區
    }

    /**
     * 測試沒有權限會拋出異常
     */
    public function test_throws_exception_when_no_permission(): void
    {
        // 模擬權限檢查失敗
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.view')
            ->willThrowException(new \Exception('權限不足'));

        $query = new ListCampusesQuery();

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('權限不足');

        $this->handler->handle($query);
    }

    /**
     * 測試沒有校區時返回空列表
     */
    public function test_returns_empty_list_when_no_campuses(): void
    {
        // 模擬權限檢查通過
        $this->permissionService
            ->expects($this->once())
            ->method('checkPermission')
            ->with('campusmanagement.view');

        $query = new ListCampusesQuery();

        $result = $this->handler->handle($query);

        $this->assertEquals(0, $result['total']);
        $this->assertCount(0, $result['data']);
        $this->assertEquals(1, $result['page']);
        $this->assertEquals(15, $result['per_page']);
        $this->assertEquals(0, $result['total_pages']);
    }
}
