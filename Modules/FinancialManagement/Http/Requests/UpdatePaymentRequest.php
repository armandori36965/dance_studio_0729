<?php

namespace Modules\FinancialManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 更新付款請求驗證
 */
class UpdatePaymentRequest extends FormRequest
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
            'amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|in:cash,credit_card,bank_transfer,online',
            'status' => 'nullable|string|in:pending,paid,cancelled,failed',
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
            'amount.numeric' => '金額必須為數字',
            'amount.min' => '金額不能為負數',
            'payment_method.in' => '付款方式無效',
            'status.in' => '付款狀態無效',
        ];
    }
}
