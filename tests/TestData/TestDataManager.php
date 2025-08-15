<?php

namespace Tests\TestData;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

/**
 * 測試資料管理器
 * 統一管理所有測試資料的載入、清理和場景切換
 */
class TestDataManager
{
    /**
     * 載入所有測試資料
     */
    public static function loadAllTestData(): void
    {
        echo "🔄 載入測試資料...\n";
        
        // 清理現有資料
        self::cleanAllData();
        
        // 載入各模組測試資料
        self::loadSharedTestData();
        self::loadCampusTestData();
        self::loadCourseTestData();
        self::loadUserTestData();
        self::loadFinancialTestData();
        self::loadAttendanceTestData();
        self::loadSystemTestData();
        
        echo "✅ 測試資料載入完成！\n";
    }
    
    /**
     * 載入特定場景的測試資料
     */
    public static function loadScenario(string $scenarioName): void
    {
        $scenarioFile = base_path("tests/TestData/Scenarios/{$scenarioName}Scenario.php");
        
        if (!file_exists($scenarioFile)) {
            throw new \Exception("測試場景檔案不存在: {$scenarioName}");
        }
        
        require_once $scenarioFile;
        $className = "Tests\\TestData\\Scenarios\\{$scenarioName}Scenario";
        $scenario = new $className();
        $scenario->load();
    }
    
    /**
     * 清理所有測試資料
     */
    public static function cleanAllData(): void
    {
        echo "🧹 清理測試資料...\n";
        
        // 按順序清理（避免外鍵約束問題）
        $tables = [
            'permission_role',
            'role_user', 
            'permissions',
            'roles',
            'users',
            'campuses',
            'courses',
            'payments',
            'attendances'
        ];
        
        foreach ($tables as $table) {
            if (DB::getSchemaBuilder()->hasTable($table)) {
                DB::table($table)->truncate();
            }
        }
        
        echo "✅ 資料清理完成！\n";
    }
    
    /**
     * 載入共享模組測試資料
     */
    private static function loadSharedTestData(): void
    {
        echo "📦 載入共享模組測試資料...\n";
        Artisan::call('db:seed', ['--class' => 'Modules\\Shared\\Database\\Seeders\\SharedDatabaseSeeder']);
    }
    
    /**
     * 載入校區管理測試資料
     */
    private static function loadCampusTestData(): void
    {
        echo "🏫 載入校區管理測試資料...\n";
        Artisan::call('db:seed', ['--class' => 'Modules\\CampusManagement\\Database\\Seeders\\CampusManagementDatabaseSeeder']);
    }
    
    /**
     * 載入課程管理測試資料
     */
    private static function loadCourseTestData(): void
    {
        echo "📚 載入課程管理測試資料...\n";
        Artisan::call('db:seed', ['--class' => 'Modules\\CourseManagement\\Database\\Seeders\\CourseManagementDatabaseSeeder']);
    }
    
    /**
     * 載入用戶管理測試資料
     */
    private static function loadUserTestData(): void
    {
        echo "👥 載入用戶管理測試資料...\n";
        Artisan::call('db:seed', ['--class' => 'Modules\\UserManagement\\Database\\Seeders\\UserManagementDatabaseSeeder']);
    }
    
    /**
     * 載入財務管理測試資料
     */
    private static function loadFinancialTestData(): void
    {
        echo "💰 載入財務管理測試資料...\n";
        Artisan::call('db:seed', ['--class' => 'Modules\\FinancialManagement\\Database\\Seeders\\FinancialManagementDatabaseSeeder']);
    }
    
    /**
     * 載入出勤管理測試資料
     */
    private static function loadAttendanceTestData(): void
    {
        echo "📊 載入出勤管理測試資料...\n";
        Artisan::call('db:seed', ['--class' => 'Modules\\AttendanceManagement\\Database\\Seeders\\AttendanceManagementDatabaseSeeder']);
    }
    
    /**
     * 載入系統管理測試資料
     */
    private static function loadSystemTestData(): void
    {
        echo "⚙️ 載入系統管理測試資料...\n";
        Artisan::call('db:seed', ['--class' => 'Modules\\SystemAdministration\\Database\\Seeders\\SystemAdministrationDatabaseSeeder']);
    }
}
