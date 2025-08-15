<?php

return [
    /*
    |--------------------------------------------------------------------------
    | 權限訊息
    |--------------------------------------------------------------------------
    |
    | 權限檢查相關的訊息，供所有模組使用
    |
    */

    'messages' => [
        'permission_denied' => '您沒有權限執行此操作',
        'role_required' => '需要特定角色才能存取此功能',
        'campus_access_denied' => '您沒有此校區的存取權限',
        'resource_access_denied' => '您沒有存取此資源的權限',
        'operation_not_allowed' => '此操作不被允許',
        'insufficient_role_level' => '您的角色等級不足以執行此操作',
    ],

    'actions' => [
        'create' => '創建',
        'read' => '讀取',
        'update' => '更新',
        'delete' => '刪除',
        'export' => '匯出',
        'import' => '匯入',
        'approve' => '核准',
        'reject' => '拒絕',
        'assign' => '分配',
        'unassign' => '取消分配',
    ],

    'resources' => [
        'users' => '用戶',
        'roles' => '角色',
        'permissions' => '權限',
        'campuses' => '校區',
        'courses' => '課程',
        'attendance' => '考勤',
        'payments' => '付款',
        'reports' => '報表',
        'system' => '系統',
    ],

    'roles' => [
        'super_admin' => '超級管理員',
        'admin' => '管理員',
        'teacher' => '教師',
        'student' => '學生',
        'parent' => '家長',
        'staff' => '職員',
    ],

    'scopes' => [
        'global' => '全域',
        'campus' => '校區',
        'personal' => '個人',
        'department' => '部門',
        'class' => '班級',
    ],
];
