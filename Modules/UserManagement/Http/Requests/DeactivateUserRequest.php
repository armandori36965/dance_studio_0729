<?php

namespace Modules\UserManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 停用用戶請求驗證
 */
class DeactivateUserRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限執行此請求
     */
    public function authorize(): bool
    {
        return $this->user()->can('usermanagement.deactivate');
    }

    /**
     * 獲取驗證規則
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'reason' => 'required|string|max:500',
            'temporary' => 'nullable|boolean',
            'deactivate_until' => 'nullable|date|after:now',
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
            'reason.required' => '停用原因是必填欄位',
            'reason.string' => '停用原因必須是字串',
            'reason.max' => '停用原因不能超過500個字元',
            'temporary.boolean' => '臨時停用標記必須是布林值',
            'deactivate_until.date' => '停用截止日期格式無效',
            'deactivate_until.after' => '停用截止日期必須在當前時間之後',
        ];
    }

    /**
     * 獲取驗證屬性名稱
     */
    public function attributes(): array
    {
        return [
            'user_id' => '用戶ID',
            'reason' => '停用原因',
            'temporary' => '臨時停用',
            'deactivate_until' => '停用截止日期',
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

        // 如果沒有指定臨時停用，預設為永久停用
        if (!$this->has('temporary')) {
            $this->merge([
                'temporary' => false
            ]);
        }
    }

    /**
     * 自定義驗證規則
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // 如果是臨時停用，必須指定截止日期
            if ($this->input('temporary') && !$this->input('deactivate_until')) {
                $validator->errors()->add('deactivate_until', '臨時停用必須指定截止日期');
            }

            // 如果不是臨時停用，不能指定截止日期
            if (!$this->input('temporary') && $this->input('deactivate_until')) {
                $validator->errors()->add('deactivate_until', '永久停用不能指定截止日期');
            }
        });
    }
}
