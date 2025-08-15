<?php

namespace Modules\Shared\Console\Commands;

use Illuminate\Console\Command;
use Tests\TestData\TestDataManager;

/**
 * 測試資料管理命令
 * 提供測試資料的載入、清理和場景管理功能
 */
class TestDataCommand extends Command
{
    /**
     * 命令名稱
     */
    protected $signature = 'test:data 
                            {action=load : 執行動作 (load|clean|scenario)}
                            {scenario? : 場景名稱 (當 action=scenario 時使用)}';

    /**
     * 命令描述
     */
    protected $description = '管理測試資料的載入、清理和場景切換';

    /**
     * 執行命令
     */
    public function handle(): int
    {
        $action = $this->argument('action');
        
        try {
            switch ($action) {
                case 'load':
                    $this->loadAllTestData();
                    break;
                    
                case 'clean':
                    $this->cleanAllData();
                    break;
                    
                case 'scenario':
                    $this->loadScenario();
                    break;
                    
                default:
                    $this->error("無效的動作: {$action}");
                    $this->info("可用動作: load, clean, scenario");
                    return 1;
            }
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("執行失敗: " . $e->getMessage());
            return 1;
        }
    }
    
    /**
     * 載入所有測試資料
     */
    private function loadAllTestData(): void
    {
        $this->info("🔄 載入所有測試資料...");
        TestDataManager::loadAllTestData();
        $this->info("✅ 測試資料載入完成！");
    }
    
    /**
     * 清理所有測試資料
     */
    private function cleanAllData(): void
    {
        if ($this->confirm('確定要清理所有測試資料嗎？')) {
            $this->info("🧹 清理測試資料...");
            TestDataManager::cleanAllData();
            $this->info("✅ 資料清理完成！");
        }
    }
    
    /**
     * 載入特定場景
     */
    private function loadScenario(): void
    {
        $scenario = $this->argument('scenario');
        
        if (!$scenario) {
            $this->error("請指定場景名稱");
            $this->info("使用方式: php artisan test:data scenario {場景名稱}");
            return;
        }
        
        $this->info("🎯 載入場景: {$scenario}");
        TestDataManager::loadScenario($scenario);
        $this->info("✅ 場景載入完成！");
    }
}
