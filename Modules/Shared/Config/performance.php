<?php

return [
    /*
    |--------------------------------------------------------------------------
    | 效能優化配置
    |--------------------------------------------------------------------------
    |
    | 這裡定義效能優化相關的配置
    |
    */

    // 組件快取配置
    'component_cache' => [
        'enabled' => env('COMPONENT_CACHE_ENABLED', true),
        'ttl' => env('COMPONENT_CACHE_TTL', 3600), // 1小時
        'prefix' => 'component_cache_',
    ],

    // 條件載入配置
    'conditional_loading' => [
        'enabled' => env('CONDITIONAL_LOADING_ENABLED', true),
        'minify' => env('CONDITIONAL_LOADING_MINIFY', false),
    ],

    // JavaScript 載入配置
    'javascript_loading' => [
        'async' => env('JS_LOADING_ASYNC', true),
        'defer' => env('JS_LOADING_DEFER', false),
        'preload' => env('JS_LOADING_PRELOAD', true),
    ],

    // CSS 載入配置
    'css_loading' => [
        'preload' => env('CSS_LOADING_PRELOAD', true),
        'critical' => env('CSS_LOADING_CRITICAL', true),
    ],

    // 效能監控配置
    'monitoring' => [
        'enabled' => env('PERFORMANCE_MONITORING_ENABLED', true),
        'log_threshold' => env('PERFORMANCE_LOG_THRESHOLD', 1000), // 1秒
        'metrics' => [
            'page_load_time' => true,
            'memory_usage' => true,
            'component_load_time' => true,
        ],
    ],

    // 快取策略
    'caching_strategy' => [
        'high_frequency_components' => [
            'navbar',
            'sidebar',
            'footer',
            'permissions',
        ],
        'medium_frequency_components' => [
            'charts',
            'tables',
            'forms',
        ],
        'low_frequency_components' => [
            'reports',
            'analytics',
            'settings',
        ],
    ],
];
