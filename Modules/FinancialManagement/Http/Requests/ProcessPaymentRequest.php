<?php

namespace Modules\FinancialManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 處理付款請求
 */
class ProcessPaymentRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限進行此請求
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
            'student_id' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'payment_method' => 'required|string|in:cash,credit_card,bank_transfer,online_payment',
            'description' => 'required|string|max:255',
            'reference' => 'nullable|string|max:255'
        ];
    }

    /**
     * 取得驗證錯誤訊息
     */
    public function messages(): array
    {
        return [
            'student_id.required' => '學生ID為必填項目',
            'student_id.integer' => '學生ID必須為整數',
            'student_id.min' => '學生ID必須大於0',
            'amount.required' => '金額為必填項目',
            'amount.numeric' => '金額必須為數字',
            'amount.min' => '金額不能為負數',
            'currency.string' => '貨幣代碼必須為字串',
            'currency.max' => '貨幣代碼不能超過3個字元',
            'payment_method.required' => '付款方式為必填項目',
            'payment_method.in' => '付款方式無效',
            'description.required' => '描述為必填項目',
            'description.string' => '描述必須為字串',
            'description.max' => '描述不能超過255個字元',
            'reference.string' => '參考號碼必須為字串',
            'reference.max' => '參考號碼不能超過255個字元'
        ];
    }
}
