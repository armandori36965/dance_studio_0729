<?php

return [
    'name' => 'UserManagement',
    
    // 權限配置
    'permissions' => [
        'create' => 'usermanagement.create',
        'read' => 'usermanagement.read',
        'update' => 'usermanagement.update',
        'delete' => 'usermanagement.delete',
        'assign_role' => 'usermanagement.assign_role',
        'manage_roles' => 'usermanagement.manage_roles',
    ],
    
    // 驗證規則配置
    'validation' => [
        'password' => [
            'min_length' => 8,
            'require_uppercase' => true,
            'require_lowercase' => true,
            'require_numbers' => true,
            'require_special_chars' => true,
        ],
        'name' => [
            'min_length' => 2,
            'max_length' => 50,
            'pattern' => '/^[\p{Han}a-zA-Z0-9\s]+$/u',
        ],
        'phone' => [
            'pattern' => '/^09\d{8}$/',
        ],
        'email' => [
            'unique' => true,
        ],
    ],
    
    // 分頁配置
    'pagination' => [
        'per_page' => 15,
        'max_per_page' => 100,
    ],
    
    // 角色配置
    'roles' => [
        'super_admin' => [
            'name' => 'super_admin',
            'display_name' => '超級管理員',
            'description' => '擁有所有權限的系統管理員',
            'permissions' => ['*'],
        ],
        'admin' => [
            'name' => 'admin',
            'display_name' => '管理員',
            'description' => '一般管理員',
            'permissions' => [
                'usermanagement.create',
                'usermanagement.read',
                'usermanagement.update',
                'usermanagement.delete',
                'campusmanagement.*',
                'coursemanagement.*',
                'attendancemanagement.*',
                'financialmanagement.*',
            ],
        ],
        'teacher' => [
            'name' => 'teacher',
            'display_name' => '教師',
            'description' => '負責教學的教師',
            'permissions' => [
                'usermanagement.read',
                'campusmanagement.read',
                'coursemanagement.*',
                'attendancemanagement.*',
                'financialmanagement.read',
            ],
        ],
        'student' => [
            'name' => 'student',
            'display_name' => '學生',
            'description' => '學習舞蹈的學生',
            'permissions' => [
                'campusmanagement.read',
                'coursemanagement.read',
                'attendancemanagement.read',
                'financialmanagement.read',
            ],
        ],
    ],
    
    // 事件配置
    'events' => [
        'user_created' => \Modules\UserManagement\Domain\Events\UserCreated::class,
        'user_updated' => \Modules\UserManagement\Domain\Events\UserUpdated::class,
        'user_deleted' => \Modules\UserManagement\Domain\Events\UserDeleted::class,
        'role_assigned' => \Modules\UserManagement\Domain\Events\RoleAssigned::class,
        'role_created' => \Modules\UserManagement\Domain\Events\RoleCreated::class,
        'role_updated' => \Modules\UserManagement\Domain\Events\RoleUpdated::class,
        'role_deleted' => \Modules\UserManagement\Domain\Events\RoleDeleted::class,
    ],
    
    // 快取配置
    'cache' => [
        'enabled' => true,
        'ttl' => 3600, // 1小時
        'prefix' => 'usermanagement',
    ],
    
    // 日誌配置
    'logging' => [
        'enabled' => true,
        'level' => 'info',
        'channel' => 'usermanagement',
    ],
];
