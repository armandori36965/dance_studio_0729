<?php

namespace Modules\UserManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 分配角色請求驗證
 */
class AssignRoleRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限進行此請求
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasPermissionTo('usermanagement.assign_role');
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
            ],
            'role_id' => [
                'required',
                'integer',
                'exists:roles,id'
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
            'user_id.exists' => '指定的用戶不存在',
            
            'role_id.required' => '角色 ID 為必填欄位',
            'role_id.integer' => '角色 ID 必須為數字',
            'role_id.exists' => '指定的角色不存在'
        ];
    }

    /**
     * 自定義驗證邏輯
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $userId = $this->input('user_id');
            $roleId = $this->input('role_id');
            
            // 檢查是否為超級管理員角色分配
            if ($roleId == 1) { // 假設 1 是超級管理員角色 ID
                $currentUser = $this->user();
                if (!$currentUser->hasRole('super_admin')) {
                    $validator->errors()->add('role_id', '只有超級管理員才能分配超級管理員角色');
                }
            }
            
            // 檢查用戶是否已經是該角色
            $user = \Modules\UserManagement\Infrastructure\Models\User::find($userId);
            if ($user && $user->hasRole($roleId)) {
                $validator->errors()->add('role_id', '用戶已經擁有此角色');
            }
        });
    }
}
