<?php

namespace Tests\TestData\Scenarios;

use Tests\TestData\TestDataManager;

/**
 * 基本系統測試場景
 * 包含基本的用戶、角色、權限和校區資料
 */
class BasicSystemScenario
{
    /**
     * 載入基本系統測試場景
     */
    public function load(): void
    {
        echo "🎯 載入基本系統測試場景...\n";
        
        // 清理現有資料
        TestDataManager::cleanAllData();
        
        // 載入基本測試資料
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Modules\\Shared\\Database\\Seeders\\SharedDatabaseSeeder']);
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Modules\\CampusManagement\\Database\\Seeders\\CampusManagementDatabaseSeeder']);
        
        echo "✅ 基本系統測試場景載入完成！\n";
        echo "📋 可用測試帳號：\n";
        echo "   - 超級管理員: admin@dancestudio.com / password123\n";
        echo "   - 教師: teacher@dancestudio.com / password123\n";
        echo "   - 學生: student@dancestudio.com / password123\n";
    }
}
