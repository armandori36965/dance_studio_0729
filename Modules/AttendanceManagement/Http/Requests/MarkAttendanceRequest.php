<?php

namespace Modules\AttendanceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * 標記出勤記錄請求驗證
 */
class MarkAttendanceRequest extends FormRequest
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
            'student_id' => [
                'required',
                'integer',
                'exists:users,id'
            ],
            'course_id' => [
                'required',
                'integer',
                'exists:courses,id'
            ],
            'attendance_date' => [
                'required',
                'date',
                'before_or_equal:today'
            ],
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
            'student_id.required' => '學生 ID 為必填項目',
            'student_id.exists' => '指定的學生不存在',
            'course_id.required' => '課程 ID 為必填項目',
            'course_id.exists' => '指定的課程不存在',
            'attendance_date.required' => '出勤日期為必填項目',
            'attendance_date.before_or_equal' => '出勤日期不能超過今天',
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
            'student_id' => '學生',
            'course_id' => '課程',
            'attendance_date' => '出勤日期',
            'status' => '出勤狀態',
            'check_in_time' => '簽到時間',
            'check_out_time' => '簽退時間',
            'notes' => '備註'
        ];
    }
}
