<?php

/**
 * 校區管理模組測試執行腳本
 * 
 * 使用方法：
 * php run_tests.php                    # 執行所有測試
 * php run_tests.php unit              # 執行單元測試
 * php run_tests.php feature           # 執行功能測試
 * php run_tests.php --coverage        # 執行測試並生成覆蓋率報告
 */

// 設置錯誤報告
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 檢查命令行參數
$testType = $argv[1] ?? 'all';
$withCoverage = in_array('--coverage', $argv);

// 設置測試路徑
$basePath = __DIR__;
$unitTestsPath = $basePath . '/Unit';
$featureTestsPath = $basePath . '/Feature';

// 執行測試
echo "🚀 開始執行校區管理模組測試...\n\n";

$command = 'vendor/bin/phpunit';

if ($withCoverage) {
    $command .= ' --coverage-html coverage-report';
    echo "📊 將生成覆蓋率報告\n";
}

switch ($testType) {
    case 'unit':
        echo "🧪 執行單元測試...\n";
        $command .= " $unitTestsPath";
        break;
        
    case 'feature':
        echo "🔧 執行功能測試...\n";
        $command .= " $featureTestsPath";
        break;
        
    default:
        echo "🧪 執行所有測試...\n";
        $command .= " $basePath";
        break;
}

echo "\n執行命令: $command\n\n";

// 執行測試
$output = [];
$returnCode = 0;
exec($command . ' 2>&1', $output, $returnCode);

// 輸出結果
foreach ($output as $line) {
    echo $line . "\n";
}

echo "\n";

if ($returnCode === 0) {
    echo "✅ 所有測試通過！\n";
    
    if ($withCoverage) {
        echo "📊 覆蓋率報告已生成在: coverage-report/index.html\n";
    }
} else {
    echo "❌ 測試失敗！\n";
    exit(1);
}

echo "\n🎉 測試完成！\n";
