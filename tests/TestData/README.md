# 測試資料管理規範

## 目錄結構

```
tests/
├── TestData/                    # 測試資料統一管理目錄
│   ├── Factories/              # 測試資料工廠
│   ├── Seeders/                # 測試資料填充器
│   ├── Fixtures/               # 測試固定資料
│   └── Scenarios/              # 測試場景資料
├── Feature/                    # 功能測試
└── Unit/                       # 單元測試
```

## 命名規範

-   測試資料檔案：`{模組名稱}TestData.php`
-   測試場景檔案：`{功能名稱}Scenario.php`
-   測試工廠檔案：`{實體名稱}Factory.php`

## 使用方式

1. 開發時使用 `php artisan test:data` 載入測試資料
2. 測試時使用 `php artisan test:scenario {場景名稱}` 載入特定場景
3. 清理測試資料使用 `php artisan test:clean`

## 注意事項

-   測試資料不應包含敏感資訊
-   所有測試資料應可重複執行
-   測試資料應有明確的版本控制
