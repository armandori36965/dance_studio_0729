<?php

return [
    'custom' => [
        'email' => [
            'unique' => '此 Email 已被使用',
            'required' => 'Email 為必填欄位',
            'email' => '請輸入有效的 Email 格式',
            'max' => 'Email 長度不能超過 255 個字符',
        ],
        'password' => [
            'required' => '密碼為必填欄位',
            'min' => '密碼至少需要 8 個字符',
            'regex' => '密碼必須包含大小寫字母、數字和特殊字符',
        ],
        'name' => [
            'required' => '姓名為必填欄位',
            'min' => '姓名至少需要 2 個字符',
            'max' => '姓名不能超過 50 個字符',
            'regex' => '姓名只能包含中文、英文、數字和空格',
        ],
        'phone' => [
            'required' => '電話號碼為必填欄位',
            'regex' => '請使用正確的台灣手機號碼格式（09xxxxxxxx）',
        ],
        'role_id' => [
            'required' => '角色為必填欄位',
            'integer' => '角色 ID 必須為數字',
            'exists' => '選擇的角色不存在',
        ],
        'user_id' => [
            'required' => '用戶 ID 為必填欄位',
            'integer' => '用戶 ID 必須為數字',
            'exists' => '指定的用戶不存在',
        ],
        'avatar' => [
            'max' => '頭像路徑不能超過 255 個字符',
        ],
    ],
    
    'attributes' => [
        'email' => '電子郵件',
        'password' => '密碼',
        'name' => '姓名',
        'phone' => '電話號碼',
        'role_id' => '角色',
        'user_id' => '用戶',
        'avatar' => '頭像',
    ],
];
