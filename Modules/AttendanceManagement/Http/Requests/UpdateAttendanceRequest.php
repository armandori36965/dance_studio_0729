<?php

namespace Modules\AttendanceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * 更新出勤記錄請求驗證
 */
class UpdateAttendanceRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限執行此請求
     */
    public function authorize(): bool
    {
        return true; // 權限檢查在 Controller 中進行
    }

    /**
     * 取得驗證規則
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in(['present', 'absent', 'late', 'excused'])
            ],
            'check_in_time' => [
                'nullable',
                'date_format:H:i:s'
            ],
            'check_out_time' => [
                'nullable',
                'date_format:H:i:s',
                'after:check_in_time'
            ],
            'notes' => [
                'nullable',
                'string',
                'max:500'
            ]
        ];
    }

    /**
     * 取得驗證錯誤訊息
     */
    public function messages(): array
    {
        return [
            'status.required' => '出勤狀態為必填項目',
            'status.in' => '出勤狀態必須為：出席、缺席、遲到或請假',
            'check_in_time.date_format' => '簽到時間格式不正確',
            'check_out_time.date_format' => '簽退時間格式不正確',
            'check_out_time.after' => '簽退時間必須晚於簽到時間',
            'notes.max' => '備註不能超過 500 個字元'
        ];
    }

    /**
     * 取得驗證屬性名稱
     */
    public function attributes(): array
    {
        return [
            'status' => '出勤狀態',
            'check_in_time' => '簽到時間',
            'check_out_time' => '簽退時間',
            'notes' => '備註'
        ];
    }
}
