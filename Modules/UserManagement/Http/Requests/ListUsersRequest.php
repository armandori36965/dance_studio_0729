<?php

namespace Modules\UserManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 用戶列表請求驗證
 */
class ListUsersRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限執行此請求
     */
    public function authorize(): bool
    {
        return $this->user()->can('usermanagement.list');
    }

    /**
     * 獲取驗證規則
     */
    public function rules(): array
    {
        return [
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'search' => 'nullable|string|max:255',
            'role_id' => 'nullable|integer|exists:roles,id',
            'status' => 'nullable|in:active,inactive,deleted',
            'sort_by' => 'nullable|in:name,email,created_at,updated_at',
            'sort_order' => 'nullable|in:asc,desc',
            'campus_id' => 'nullable|integer|exists:campuses,id',
        ];
    }

    /**
     * 獲取驗證錯誤訊息
     */
    public function messages(): array
    {
        return [
            'page.integer' => '頁碼必須是整數',
            'page.min' => '頁碼不能小於1',
            'per_page.integer' => '每頁數量必須是整數',
            'per_page.min' => '每頁數量不能小於1',
            'per_page.max' => '每頁數量不能超過100',
            'search.string' => '搜尋關鍵字必須是字串',
            'search.max' => '搜尋關鍵字不能超過255個字元',
            'role_id.integer' => '角色ID必須是整數',
            'role_id.exists' => '指定的角色不存在',
            'status.in' => '狀態值無效',
            'sort_by.in' => '排序欄位無效',
            'sort_order.in' => '排序方向無效',
            'campus_id.integer' => '校區ID必須是整數',
            'campus_id.exists' => '指定的校區不存在',
        ];
    }

    /**
     * 獲取驗證屬性名稱
     */
    public function attributes(): array
    {
        return [
            'page' => '頁碼',
            'per_page' => '每頁數量',
            'search' => '搜尋關鍵字',
            'role_id' => '角色ID',
            'status' => '狀態',
            'sort_by' => '排序欄位',
            'sort_order' => '排序方向',
            'campus_id' => '校區ID',
        ];
    }

    /**
     * 準備驗證資料
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'page' => $this->get('page', 1),
            'per_page' => $this->get('per_page', 15),
            'sort_by' => $this->get('sort_by', 'created_at'),
            'sort_order' => $this->get('sort_order', 'desc'),
        ]);
    }
}
