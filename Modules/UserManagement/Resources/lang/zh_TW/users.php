<?php

return [
    /*
    |--------------------------------------------------------------------------
    | 用戶管理語言檔案
    |--------------------------------------------------------------------------
    |
    | UserManagement 模組特定的語言檔案
    | 可以引用 Shared 模組的共用語言檔案
    |
    */

    'titles' => [
        'user_management' => '用戶管理',
        'create_user' => '新增用戶',
        'edit_user' => '編輯用戶',
        'user_list' => '用戶列表',
        'user_profile' => '用戶檔案',
    ],

    'fields' => [
        'name' => '姓名',
        'email' => '電子郵件',
        'password' => '密碼',
        'password_confirmation' => '確認密碼',
        'phone' => '電話',
        'role' => '角色',
        'status' => '狀態',
        'avatar' => '頭像',
        'created_at' => '建立時間',
        'updated_at' => '更新時間',
        'last_login_at' => '最後登入時間',
    ],

    'messages' => [
        'user_created' => '用戶建立成功',
        'user_updated' => '用戶更新成功',
        'user_deleted' => '用戶刪除成功',
        'user_activated' => '用戶已啟用',
        'user_deactivated' => '用戶已停用',
        'password_reset' => '密碼重設成功',
        'role_assigned' => '角色分配成功',
        'role_removed' => '角色移除成功',
        
        // 引用 Shared 模組的錯誤訊息
        'permission_denied' => __('shared::permissions.messages.permission_denied'),
        'insufficient_permissions' => __('shared::errors.authorization.insufficient_permissions'),
    ],

    'validation' => [
        'name_required' => '姓名為必填欄位',
        'email_required' => '電子郵件為必填欄位',
        'email_unique' => '此電子郵件已被使用',
        'password_required' => '密碼為必填欄位',
        'password_min' => '密碼至少需要 8 個字符',
        'password_confirmed' => '密碼確認不符',
        'phone_required' => '電話為必填欄位',
        'role_required' => '角色為必填欄位',
        
        // 引用 Shared 模組的驗證訊息
        'invalid_email' => __('shared::errors.validation.invalid_email'),
        'password_too_short' => __('shared::errors.validation.password_too_short'),
    ],

    'status' => [
        'active' => '啟用',
        'inactive' => '停用',
        'pending' => '待驗證',
        'suspended' => '已停權',
    ],

    'actions' => [
        'create_user' => '新增用戶',
        'edit_user' => '編輯用戶',
        'delete_user' => '刪除用戶',
        'activate_user' => '啟用用戶',
        'deactivate_user' => '停用用戶',
        'reset_password' => '重設密碼',
        'assign_role' => '分配角色',
        'view_profile' => '檢視檔案',
        'export_users' => '匯出用戶',
        'import_users' => '匯入用戶',
    ],

    'confirmations' => [
        'delete_user' => '確定要刪除用戶 ":name" 嗎？此操作無法復原。',
        'deactivate_user' => '確定要停用用戶 ":name" 嗎？',
        'activate_user' => '確定要啟用用戶 ":name" 嗎？',
        'reset_password' => '確定要重設用戶 ":name" 的密碼嗎？',
        
        // 引用 Shared 模組的確認訊息
        'confirm_delete' => __('shared::common.messages.confirm_delete'),
    ],
];
