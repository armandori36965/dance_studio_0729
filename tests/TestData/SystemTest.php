<?php

namespace Tests\TestData;

require_once __DIR__ . '/../../vendor/autoload.php';

// 啟動 Laravel 應用
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

/**
 * 舞蹈工作室管理系統測試
 * 統一測試入口點
 */
class SystemTest
{
    /**
     * 執行系統測試
     */
    public static function run(): void
    {
        echo "🎉 舞蹈工作室管理系統測試\n";
        echo "========================\n\n";

        // 載入測試資料
        TestDataManager::loadAllTestData();

        // 執行各項測試
        self::testUserData();
        self::testCampusData();
        self::testCQRS();
        self::testJWT();

        echo "\n🎯 系統測試完成！\n";
        echo "您可以使用以下帳號登入系統：\n";
        echo "- 超級管理員: admin@dancestudio.com / password123\n";
        echo "- 教師: teacher@dancestudio.com / password123\n";
        echo "- 學生: student@dancestudio.com / password123\n";
    }

    /**
     * 測試用戶資料
     */
    private static function testUserData(): void
    {
        echo "1. 檢查用戶資料...\n";
        $users = \Modules\Shared\Domain\Entities\User::all();
        foreach ($users as $user) {
            echo "   - {$user->name} ({$user->email}) - 角色: {$user->role}\n";
        }
    }

    /**
     * 測試校區資料
     */
    private static function testCampusData(): void
    {
        echo "\n2. 檢查校區資料...\n";
        $campuses = \Modules\CampusManagement\Domain\Entities\Campus::all();
        foreach ($campuses as $campus) {
            echo "   - {$campus->name} - {$campus->address}\n";
        }
    }

    /**
     * 測試 CQRS 功能
     */
    private static function testCQRS(): void
    {
        echo "\n3. 測試 CQRS 功能...\n";
        try {
            $commandBus = app(\Modules\Shared\Application\CommandBus::class);
            $queryBus = app(\Modules\Shared\Application\QueryBus::class);
            
            echo "   ✅ CommandBus 和 QueryBus 註冊成功\n";
            
            // 測試查詢用戶
            $query = new \Modules\Shared\Application\Queries\GetUserByIdQuery(
                new \Modules\Shared\Domain\ValueObjects\UserId(1)
            );
            $user = $queryBus->handle($query);
            if ($user) {
                echo "   ✅ 查詢用戶成功: {$user->name}\n";
            }
            
        } catch (\Exception $e) {
            echo "   ❌ CQRS 測試失敗: " . $e->getMessage() . "\n";
        }
    }

    /**
     * 測試 JWT 認證
     */
    private static function testJWT(): void
    {
        echo "\n4. 測試 JWT 認證...\n";
        try {
            $user = \Modules\Shared\Domain\Entities\User::where('email', 'admin@dancestudio.com')->first();
            if ($user) {
                $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);
                echo "   ✅ JWT Token 生成成功\n";
                echo "   Token: " . substr($token, 0, 20) . "...\n";
            }
        } catch (\Exception $e) {
            echo "   ❌ JWT 測試失敗: " . $e->getMessage() . "\n";
        }
    }
}

// 如果直接執行此檔案，則運行測試
if (basename(__FILE__) === basename($_SERVER['SCRIPT_NAME'])) {
    SystemTest::run();
}
