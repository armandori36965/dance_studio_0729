<?php

namespace Tests\Feature;

use Tests\TestCase;
use Modules\UserManagement\Infrastructure\Models\User;
use Modules\Shared\Infrastructure\Models\AuditLog;
use Modules\Shared\Database\Factories\AuditLogFactory;

class FakerChineseTest extends TestCase
{
    /**
     * 測試 Faker 是否生成中文姓名
     */
    public function test_faker_generates_chinese_names(): void
    {
        // 創建用戶工廠實例
        $user = User::factory()->make();
        
        // 驗證姓名包含中文字符
        $this->assertMatchesRegularExpression('/[\x{4e00}-\x{9fff}]/u', $user->name);
        
        // 輸出生成的姓名以供檢查
        echo "生成的姓名: " . $user->name . "\n";
    }

    /**
     * 測試 Faker 是否生成中文描述
     */
    public function test_faker_generates_chinese_descriptions(): void
    {
        // 創建審計日誌工廠實例
        $auditLog = AuditLogFactory::new()->make();
        
        // 驗證描述包含中文字符
        $this->assertMatchesRegularExpression('/[\x{4e00}-\x{9fff}]/u', $auditLog->description);
        
        // 輸出生成的描述以供檢查
        echo "生成的描述: " . $auditLog->description . "\n";
    }

    /**
     * 測試多個用戶的中文姓名生成
     */
    public function test_multiple_chinese_names(): void
    {
        // 逐個創建用戶以避免 intl 擴展問題
        for ($i = 0; $i < 3; $i++) {
            $user = User::factory()->make();
            $this->assertMatchesRegularExpression('/[\x{4e00}-\x{9fff}]/u', $user->name);
            echo "用戶姓名: " . $user->name . "\n";
        }
    }

    /**
     * 測試不同狀態的中文描述
     */
    public function test_chinese_audit_log_states(): void
    {
        // 測試登入狀態
        $loginLog = AuditLogFactory::new()->userLogin()->make();
        $this->assertEquals('用戶登入系統', $loginLog->description);
        
        // 測試登出狀態
        $logoutLog = AuditLogFactory::new()->userLogout()->make();
        $this->assertEquals('用戶登出系統', $logoutLog->description);
        
        // 測試創建資源狀態
        $createLog = AuditLogFactory::new()->createResource()->make();
        $this->assertEquals('創建新資源', $createLog->description);
        
        echo "登入描述: " . $loginLog->description . "\n";
        echo "登出描述: " . $logoutLog->description . "\n";
        echo "創建描述: " . $createLog->description . "\n";
    }
}
