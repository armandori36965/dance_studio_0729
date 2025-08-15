<?php

return [
    /*
    |--------------------------------------------------------------------------
    | 共用訊息
    |--------------------------------------------------------------------------
    |
    | 系統共用的通用訊息，供所有模組使用
    |
    */

    'actions' => [
        'save' => '儲存',
        'cancel' => '取消',
        'delete' => '刪除',
        'edit' => '編輯',
        'view' => '檢視',
        'create' => '新增',
        'update' => '更新',
        'back' => '返回',
        'next' => '下一步',
        'previous' => '上一步',
        'submit' => '送出',
        'reset' => '重設',
        'search' => '搜尋',
        'filter' => '篩選',
        'export' => '匯出',
        'import' => '匯入',
        'download' => '下載',
        'upload' => '上傳',
        'print' => '列印',
        'refresh' => '重新整理',
        'close' => '關閉',
        'confirm' => '確認',
        'approve' => '核准',
        'reject' => '拒絕',
    ],

    'status' => [
        'active' => '啟用',
        'inactive' => '停用',
        'pending' => '待處理',
        'approved' => '已核准',
        'rejected' => '已拒絕',
        'completed' => '已完成',
        'cancelled' => '已取消',
        'draft' => '草稿',
        'published' => '已發布',
        'archived' => '已封存',
    ],

    'messages' => [
        'success' => '操作成功',
        'error' => '操作失敗',
        'warning' => '警告',
        'info' => '資訊',
        'loading' => '載入中...',
        'no_data' => '沒有資料',
        'no_results' => '沒有搜尋結果',
        'confirm_delete' => '確定要刪除嗎？此操作無法復原。',
        'confirm_action' => '確定要執行此操作嗎？',
        'changes_saved' => '變更已儲存',
        'changes_not_saved' => '變更未儲存',
        'data_updated' => '資料已更新',
        'data_created' => '資料已建立',
        'data_deleted' => '資料已刪除',
    ],

    'time' => [
        'now' => '現在',
        'today' => '今天',
        'yesterday' => '昨天',
        'tomorrow' => '明天',
        'this_week' => '本週',
        'last_week' => '上週',
        'next_week' => '下週',
        'this_month' => '本月',
        'last_month' => '上月',
        'next_month' => '下月',
        'this_year' => '今年',
        'last_year' => '去年',
        'next_year' => '明年',
    ],

    'pagination' => [
        'showing' => '顯示',
        'to' => '至',
        'of' => '共',
        'entries' => '筆記錄',
        'previous' => '上一頁',
        'next' => '下一頁',
        'first' => '第一頁',
        'last' => '最後一頁',
        'per_page' => '每頁顯示',
        'items' => '筆',
    ],

    'validation' => [
        'required' => ':field 為必填欄位',
        'email' => ':field 必須是有效的電子郵件地址',
        'min' => ':field 至少需要 :min 個字符',
        'max' => ':field 不能超過 :max 個字符',
        'numeric' => ':field 必須是數字',
        'integer' => ':field 必須是整數',
        'date' => ':field 必須是有效的日期',
        'unique' => ':field 已存在',
        'confirmed' => ':field 確認不符',
        'accepted' => ':field 必須接受',
    ],
];
