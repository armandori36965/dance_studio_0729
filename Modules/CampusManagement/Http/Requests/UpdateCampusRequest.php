<?php

namespace Modules\CampusManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 更新校區請求驗證
 */
class UpdateCampusRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限執行此請求
     */
    public function authorize(): bool
    {
        return true; // 權限檢查在CommandHandler中進行
    }

    /**
     * 獲取驗證規則
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100|min:2',
            'address' => 'required|string|max:500|min:5',
            'phone' => 'required|string|min:8|max:15',
            'email' => 'required|email|max:255',
            'description' => 'nullable|string|max:1000',
        ];
    }

    /**
     * 獲取驗證錯誤訊息
     */
    public function messages(): array
    {
        return [
            'name.required' => '校區名稱不能為空',
            'name.max' => '校區名稱不能超過100個字符',
            'name.min' => '校區名稱不能少於2個字符',
            'address.required' => '地址不能為空',
            'address.max' => '地址不能超過500個字符',
            'address.min' => '地址不能少於5個字符',
            'phone.required' => '電話號碼不能為空',
            'phone.regex' => '電話號碼格式無效',
            'email.required' => 'Email不能為空',
            'email.email' => 'Email格式無效',
            'email.max' => 'Email不能超過255個字符',
            'description.max' => '描述不能超過1000個字符',
        ];
    }
}
