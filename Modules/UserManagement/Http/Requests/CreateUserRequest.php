<?php

namespace Modules\UserManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * 創建用戶請求驗證
 */
class CreateUserRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限進行此請求
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasPermissionTo('usermanagement.create');
    }

    /**
     * 獲取驗證規則
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
                'unique:users,email',
                'max:255'
            ],
            'password' => [
                'required',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/'
            ],
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/^[\p{Han}a-zA-Z0-9\s]+$/u'
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^09\d{8}$/'
            ],
            'role_id' => [
                'required',
                'integer',
                'exists:roles,id'
            ],
            'avatar' => [
                'nullable',
                'string',
                'max:255'
            ]
        ];
    }

    /**
     * 獲取自定義錯誤訊息
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Email 為必填欄位',
            'email.email' => '請輸入有效的 Email 格式',
            'email.unique' => '此 Email 已被使用',
            'email.max' => 'Email 長度不能超過 255 個字符',
            
            'password.required' => '密碼為必填欄位',
            'password.min' => '密碼至少需要 8 個字符',
            'password.regex' => '密碼必須包含大小寫字母、數字和特殊字符',
            
            'name.required' => '姓名為必填欄位',
            'name.min' => '姓名至少需要 2 個字符',
            'name.max' => '姓名不能超過 50 個字符',
            'name.regex' => '姓名只能包含中文、英文、數字和空格',
            
            'phone.required' => '電話號碼為必填欄位',
            'phone.regex' => '請使用正確的台灣手機號碼格式（09xxxxxxxx）',
            
            'role_id.required' => '角色為必填欄位',
            'role_id.integer' => '角色 ID 必須為數字',
            'role_id.exists' => '選擇的角色不存在',
            
            'avatar.max' => '頭像路徑不能超過 255 個字符'
        ];
    }

    /**
     * 獲取驗證後的資料
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        
        // 清理資料
        if (isset($validated['name'])) {
            $validated['name'] = trim($validated['name']);
        }
        
        if (isset($validated['phone'])) {
            $validated['phone'] = trim($validated['phone']);
        }
        
        return $validated;
    }
}
