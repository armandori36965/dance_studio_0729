<?php

namespace Modules\FinancialManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 建立付款請求驗證
 */
class CreatePaymentRequest extends FormRequest
{
    /**
     * 決定是否授權此請求
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * 取得驗證規則
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'course_id' => 'required|integer|exists:courses,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,credit_card,bank_transfer,online',
            'transaction_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * 取得自訂錯誤訊息
     */
    public function messages(): array
    {
        return [
            'user_id.required' => '用戶 ID 為必填欄位',
            'user_id.exists' => '指定的用戶不存在',
            'course_id.required' => '課程 ID 為必填欄位',
            'course_id.exists' => '指定的課程不存在',
            'amount.required' => '金額為必填欄位',
            'amount.numeric' => '金額必須為數字',
            'amount.min' => '金額不能為負數',
            'payment_method.required' => '付款方式為必填欄位',
            'payment_method.in' => '付款方式無效',
        ];
    }
}
