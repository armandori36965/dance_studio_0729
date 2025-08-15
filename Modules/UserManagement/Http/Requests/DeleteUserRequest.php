<?php

namespace Modules\UserManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\UserManagement\Infrastructure\Models\User;

/**
 * 刪除用戶請求驗證
 */
class DeleteUserRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限進行此請求
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasPermissionTo('usermanagement.delete');
    }

    /**
     * 獲取驗證規則
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id'
            ]
        ];
    }

    /**
     * 獲取自定義錯誤訊息
     */
    public function messages(): array
    {
        return [
            'user_id.required' => '用戶 ID 為必填欄位',
            'user_id.integer' => '用戶 ID 必須為數字',
            'user_id.exists' => '指定的用戶不存在'
        ];
    }

    /**
     * 自定義驗證邏輯
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $userId = $this->input('user_id');
            $user = User::find($userId);
            
            if ($user) {
                // 檢查是否為超級管理員
                if ($user->hasRole('super_admin')) {
                    $validator->errors()->add('user_id', '不能刪除超級管理員');
                }
                
                // 檢查是否為當前登入用戶
                if ($user->id === $this->user()->id) {
                    $validator->errors()->add('user_id', '不能刪除自己的帳號');
                }
                
                // 檢查是否有其他管理員
                if ($user->hasRole('admin')) {
                    $adminCount = User::role('admin')->count();
                    if ($adminCount <= 1) {
                        $validator->errors()->add('user_id', '系統至少需要保留一名管理員');
                    }
                }
            }
        });
    }
}
