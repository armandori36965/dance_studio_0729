<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shared Module Configuration
    |--------------------------------------------------------------------------
    |
    | 這裡定義 Shared 模組的配置選項
    |
    */

    'name' => 'Shared',
    'version' => '1.0.0',
    'description' => '共享模組，提供跨模組的基礎設施服務',

    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    */
    'security' => [
        'jwt' => [
            'secret' => env('JWT_SECRET'),
            'ttl' => env('JWT_TTL', 60), // 分鐘
            'refresh_ttl' => env('JWT_REFRESH_TTL', 20160), // 分鐘
        ],
        'encryption' => [
            'algorithm' => 'AES-256-CBC',
            'key' => env('APP_KEY'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Configuration
    |--------------------------------------------------------------------------
    */
    'notifications' => [
        'sweetalert2' => [
            'enabled' => true,
            'position' => 'top-end',
            'timer' => 3000,
            'timer_progress_bar' => true,
        ],
        'email' => [
            'enabled' => true,
            'from_address' => env('MAIL_FROM_ADDRESS'),
            'from_name' => env('MAIL_FROM_NAME'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Error Tracking Configuration
    |--------------------------------------------------------------------------
    */
    'error_tracking' => [
        'enabled' => true,
        'log_to_database' => true,
        'log_to_file' => true,
        'max_log_entries' => 10000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Event Sourcing Configuration
    |--------------------------------------------------------------------------
    */
    'event_sourcing' => [
        'enabled' => true,
        'table_name' => 'event_store',
        'snapshot_interval' => 100, // 每 100 個事件建立一次快照
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit Log Configuration
    |--------------------------------------------------------------------------
    */
    'audit_log' => [
        'enabled' => true,
        'table_name' => 'audit_logs',
        'retention_days' => 365, // 保留天數
        'log_levels' => ['error', 'warning', 'info', 'activity'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Module Configuration
    |--------------------------------------------------------------------------
    */
    'modules' => [
        'usermanagement' => [
            'enabled' => true,
            'version' => '1.0.0',
            'name' => '使用者管理',
        ],
        'campusmanagement' => [
            'enabled' => true,
            'version' => '1.0.0',
            'name' => '校區管理',
        ],
        'coursemanagement' => [
            'enabled' => true,
            'version' => '1.0.0',
            'name' => '課程管理',
        ],
        'attendancemanagement' => [
            'enabled' => true,
            'version' => '1.0.0',
            'name' => '出勤管理',
        ],
        'financialmanagement' => [
            'enabled' => true,
            'version' => '1.0.0',
            'name' => '財務管理',
        ],
        'systemadministration' => [
            'enabled' => true,
            'version' => '1.0.0',
            'name' => '系統管理',
        ],
    ],
];
