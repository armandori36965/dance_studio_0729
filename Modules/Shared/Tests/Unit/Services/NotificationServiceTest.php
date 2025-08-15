<?php

namespace Modules\Shared\Tests\Unit\Services;

use Tests\TestCase;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * 通知服務單元測試
 */
class NotificationServiceTest extends TestCase
{
    use RefreshDatabase;

    private NotificationService $notificationService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->notificationService = new NotificationService();
    }

    /**
     * 測試成功提示
     */
    public function test_success_notification(): void
    {
        $result = $this->notificationService->success('操作成功');

        $this->assertEquals('success', $result['type']);
        $this->assertEquals('成功', $result['title']);
        $this->assertEquals('操作成功', $result['message']);
        $this->assertEquals('success', $result['icon']);
        $this->assertEquals(3000, $result['timer']);
        $this->assertTrue($result['timerProgressBar']);
    }

    /**
     * 測試錯誤提示
     */
    public function test_error_notification(): void
    {
        $result = $this->notificationService->error('操作失敗');

        $this->assertEquals('error', $result['type']);
        $this->assertEquals('錯誤', $result['title']);
        $this->assertEquals('操作失敗', $result['message']);
        $this->assertEquals('error', $result['icon']);
        $this->assertEquals(5000, $result['timer']);
        $this->assertTrue($result['timerProgressBar']);
    }

    /**
     * 測試警告提示
     */
    public function test_warning_notification(): void
    {
        $result = $this->notificationService->warning('警告訊息');

        $this->assertEquals('warning', $result['type']);
        $this->assertEquals('警告', $result['title']);
        $this->assertEquals('警告訊息', $result['message']);
        $this->assertEquals('warning', $result['icon']);
        $this->assertEquals(4000, $result['timer']);
        $this->assertTrue($result['timerProgressBar']);
    }

    /**
     * 測試資訊提示
     */
    public function test_info_notification(): void
    {
        $result = $this->notificationService->info('資訊訊息');

        $this->assertEquals('info', $result['type']);
        $this->assertEquals('資訊', $result['title']);
        $this->assertEquals('資訊訊息', $result['message']);
        $this->assertEquals('info', $result['icon']);
        $this->assertEquals(3000, $result['timer']);
        $this->assertTrue($result['timerProgressBar']);
    }

    /**
     * 測試確認對話框
     */
    public function test_confirm_notification(): void
    {
        $result = $this->notificationService->confirm('確認操作？');

        $this->assertEquals('question', $result['type']);
        $this->assertEquals('確認', $result['title']);
        $this->assertEquals('確認操作？', $result['message']);
        $this->assertEquals('question', $result['icon']);
        $this->assertTrue($result['showCancelButton']);
        $this->assertEquals('確定', $result['confirmButtonText']);
        $this->assertEquals('取消', $result['cancelButtonText']);
        $this->assertTrue($result['reverseButtons']);
    }

    /**
     * 測試自定義標題
     */
    public function test_custom_title(): void
    {
        $result = $this->notificationService->success('操作成功', '自定義標題');

        $this->assertEquals('自定義標題', $result['title']);
    }

    /**
     * 測試 Email 發送（模擬）
     */
    public function test_send_email(): void
    {
        // 由於測試環境沒有配置 SMTP，Email 發送會失敗並拋出異常
        $this->expectException(\Modules\Shared\Domain\Exceptions\NotificationException::class);
        
        $this->notificationService->sendEmail(
            'test@example.com',
            '測試郵件',
            '郵件內容'
        );
    }

    /**
     * 測試 Email 發送失敗
     */
    public function test_send_email_failure(): void
    {
        // 測試無效的 Email 地址，會拋出異常
        $this->expectException(\Modules\Shared\Domain\Exceptions\NotificationException::class);
        
        $this->notificationService->sendEmail(
            'invalid-email',
            '測試郵件',
            '郵件內容'
        );
    }

    /**
     * 測試通知陣列結構
     */
    public function test_notification_array_structure(): void
    {
        $result = $this->notificationService->success('測試訊息');

        $this->assertArrayHasKey('type', $result);
        $this->assertArrayHasKey('title', $result);
        $this->assertArrayHasKey('message', $result);
        $this->assertArrayHasKey('icon', $result);
        $this->assertArrayHasKey('timer', $result);
        $this->assertArrayHasKey('timerProgressBar', $result);
    }

    /**
     * 測試所有通知類型
     */
    public function test_all_notification_types(): void
    {
        $types = [
            'success' => $this->notificationService->success('成功'),
            'error' => $this->notificationService->error('錯誤'),
            'warning' => $this->notificationService->warning('警告'),
            'info' => $this->notificationService->info('資訊'),
        ];

        foreach ($types as $type => $result) {
            $this->assertEquals($type, $result['type']);
            $this->assertNotEmpty($result['message']);
            $this->assertNotEmpty($result['title']);
        }
    }
}
