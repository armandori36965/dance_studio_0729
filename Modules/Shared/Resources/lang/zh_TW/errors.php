<?php

return [
    /*
    |--------------------------------------------------------------------------
    | 錯誤訊息
    |--------------------------------------------------------------------------
    |
    | 系統共用的錯誤訊息，供所有模組使用
    |
    */

    'authorization' => [
        'insufficient_permissions' => '權限不足，無法執行此操作',
        'access_denied' => '拒絕存取',
        'unauthorized' => '未授權的操作',
        'forbidden' => '禁止存取此資源',
    ],

    'validation' => [
        'invalid_email' => '無效的電子郵件格式',
        'password_too_short' => '密碼長度不足，至少需要 :min 個字符',
        'password_too_weak' => '密碼強度不足，請包含大小寫字母、數字和特殊字符',
        'required_field' => ':field 為必填欄位',
        'unique_field' => ':field 已存在，請使用其他值',
        'invalid_format' => ':field 格式不正確',
    ],

    'database' => [
        'connection_error' => '資料庫連線錯誤',
        'query_error' => '資料庫查詢錯誤',
        'transaction_failed' => '資料庫交易失敗',
        'record_not_found' => '找不到指定的記錄',
        'duplicate_entry' => '重複的資料記錄',
    ],

    'system' => [
        'internal_error' => '系統內部錯誤',
        'network_error' => '網路連線錯誤',
        'service_unavailable' => '服務暫時無法使用',
        'maintenance_mode' => '系統維護中，請稍後再試',
        'file_not_found' => '找不到指定的檔案',
        'upload_failed' => '檔案上傳失敗',
    ],

    'security' => [
        'invalid_token' => '無效的認證令牌',
        'token_expired' => '認證令牌已過期',
        'session_expired' => '會話已過期，請重新登入',
        'too_many_attempts' => '嘗試次數過多，請稍後再試',
        'suspicious_activity' => '檢測到可疑活動',
    ],

    'business' => [
        'business_rule_violation' => '違反業務規則',
        'invalid_operation' => '無效的操作',
        'state_transition_error' => '狀態轉換錯誤',
        'constraint_violation' => '違反資料約束',
    ],
];
