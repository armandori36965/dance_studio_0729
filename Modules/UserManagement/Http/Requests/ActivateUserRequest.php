<?php

namespace Modules\UserManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 啟用用戶請求驗證
 */
class ActivateUserRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限執行此請求
     */
    public function authorize(): bool
    {
        return $this->user()->can('usermanagement.activate');
    }

    /**
     * 獲取驗證規則
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'reason' => 'nullable|string|max:500',
        ];
    }

    /**
     * 獲取驗證錯誤訊息
     */
    public function messages(): array
    {
        return [
            'user_id.required' => '用戶ID是必填欄位',
            'user_id.integer' => '用戶ID必須是整數',
            'user_id.exists' => '指定的用戶不存在',
            'reason.string' => '啟用原因必須是字串',
            'reason.max' => '啟用原因不能超過500個字元',
        ];
    }

    /**
     * 獲取驗證屬性名稱
     */
    public function attributes(): array
    {
        return [
            'user_id' => '用戶ID',
            'reason' => '啟用原因',
        ];
    }

    /**
     * 準備驗證資料
     */
    protected function prepareForValidation(): void
    {
        // 如果 user_id 在路由參數中，將其合併到請求資料中
        if ($this->route('user')) {
            $this->merge([
                'user_id' => $this->route('user')
            ]);
        }
    }
}
