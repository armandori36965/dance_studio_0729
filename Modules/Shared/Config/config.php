<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shared Module Configuration
    |--------------------------------------------------------------------------
    |
    | 這裡是 Shared 模組的配置設定
    |
    */

    'name' => 'Shared',

    /*
    |--------------------------------------------------------------------------
    | 通知設定
    |--------------------------------------------------------------------------
    */
    'notification' => [
        'email' => [
            'enabled' => env('NOTIFICATION_EMAIL_ENABLED', true),
            'from_address' => env('MAIL_FROM_ADDRESS', 'noreply@example.com'),
            'from_name' => env('MAIL_FROM_NAME', '舞蹈工作室管理系統'),
        ],
        'sweetalert' => [
            'enabled' => true,
            'position' => 'top-end',
            'timer' => 3000,
            'timer_progress_bar' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 資安設定
    |--------------------------------------------------------------------------
    */
    'security' => [
        'jwt' => [
            'ttl' => env('JWT_TTL', 60), // 分鐘
            'refresh_ttl' => env('JWT_REFRESH_TTL', 20160), // 分鐘
            'secret' => env('JWT_SECRET'),
        ],
        'encryption' => [
            'algorithm' => 'AES-256-CBC',
            'key' => env('APP_KEY'),
        ],
        'permissions' => [
            'cache_ttl' => 3600, // 秒
            'super_admin_role' => 'super_admin',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 快取設定
    |--------------------------------------------------------------------------
    */
    'cache' => [
        'default_ttl' => 3600, // 秒
        'strategies' => [
            'redis' => [
                'enabled' => env('CACHE_DRIVER') === 'redis',
                'connection' => 'default',
            ],
            'file' => [
                'enabled' => env('CACHE_DRIVER') === 'file',
                'path' => storage_path('framework/cache/shared'),
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 佇列設定
    |--------------------------------------------------------------------------
    */
    'queue' => [
        'default' => env('QUEUE_CONNECTION', 'database'),
        'connections' => [
            'notifications' => [
                'driver' => 'database',
                'table' => 'jobs',
                'queue' => 'notifications',
                'retry_after' => 90,
            ],
            'reports' => [
                'driver' => 'database',
                'table' => 'jobs',
                'queue' => 'reports',
                'retry_after' => 300,
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 監控設定
    |--------------------------------------------------------------------------
    */
    'monitoring' => [
        'error_tracking' => [
            'enabled' => true,
            'max_errors_per_day' => 100,
            'critical_error_notification' => true,
        ],
        'performance' => [
            'enabled' => true,
            'slow_query_threshold' => 5.0, // 秒
            'memory_limit_threshold' => 128, // MB
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 審計日誌設定
    |--------------------------------------------------------------------------
    */
    'audit' => [
        'enabled' => true,
        'log_user_actions' => true,
        'log_system_events' => true,
        'retention_days' => 365,
        'sensitive_fields' => [
            'password',
            'password_confirmation',
            'token',
            'api_key',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Event Sourcing 設定
    |--------------------------------------------------------------------------
    */
    'event_sourcing' => [
        'enabled' => true,
        'store_events' => true,
        'replay_events' => true,
        'snapshot_frequency' => 100, // 每 100 個事件建立一次快照
    ],

    /*
    |--------------------------------------------------------------------------
    | 交易設定
    |--------------------------------------------------------------------------
    */
    'transactions' => [
        'default_attempts' => 1,
        'max_attempts' => 3,
        'retry_delay' => 1000, // 毫秒
        'timeout' => 30, // 秒
    ],

    /*
    |--------------------------------------------------------------------------
    | 驗證設定
    |--------------------------------------------------------------------------
    */
    'validation' => [
        'password' => [
            'min_length' => 8,
            'require_uppercase' => true,
            'require_lowercase' => true,
            'require_numbers' => true,
            'require_special_chars' => true,
        ],
        'phone' => [
            'format' => '/^09\d{8}$/', // 台灣手機號碼格式
        ],
        'id_number' => [
            'format' => '/^[A-Z][12]\d{8}$/', // 台灣身份證字號格式
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 系統設定
    |--------------------------------------------------------------------------
    */
    'system' => [
        'timezone' => 'Asia/Taipei',
        'locale' => 'zh_TW',
        'maintenance_mode' => [
            'enabled' => false,
            'allowed_ips' => ['127.0.0.1'],
        ],
    ],
];
