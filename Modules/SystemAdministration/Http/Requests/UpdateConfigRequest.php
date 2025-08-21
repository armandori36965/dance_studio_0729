<?php

namespace Modules\SystemAdministration\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 更新配置請求驗證
 */
class UpdateConfigRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限進行此請求
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * 獲取驗證規則
     */
    public function rules(): array
    {
        return [
            'value' => 'required|string|max:1000',
            'description' => 'sometimes|string|max:500',
            'is_encrypted' => 'sometimes|boolean',
        ];
    }

    /**
     * 獲取自定義錯誤訊息
     */
    public function messages(): array
    {
        return [
            'value.required' => '配置值是必填的',
            'value.max' => '配置值不能超過 1000 個字符',
            'description.max' => '配置描述不能超過 500 個字符',
            'is_encrypted.boolean' => '加密狀態必須是布林值',
        ];
    }
}


