<?php

namespace Modules\AttendanceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 批次標記出勤請求驗證
 */
class BatchMarkAttendanceRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限執行此請求
     */
    public function authorize(): bool
    {
        return $this->user()->can('attendancemanagement.batch_mark');
    }

    /**
     * 取得驗證規則
     */
    public function rules(): array
    {
        return [
            'course_id' => 'required|exists:courses,id',
            'attendance_date' => 'required|date|before_or_equal:today',
            'student_attendances' => 'required|array|min:1',
            'student_attendances.*' => 'required|in:present,absent,late,excused',
            'notes' => 'nullable|string|max:500'
        ];
    }

    /**
     * 取得自定義錯誤訊息
     */
    public function messages(): array
    {
        return [
            'course_id.required' => '請選擇課程',
            'course_id.exists' => '選擇的課程不存在',
            'attendance_date.required' => '請選擇出勤日期',
            'attendance_date.date' => '出勤日期格式不正確',
            'attendance_date.before_or_equal' => '出勤日期不能超過今天',
            'student_attendances.required' => '請至少選擇一名學生',
            'student_attendances.array' => '學生出勤資料格式不正確',
            'student_attendances.min' => '請至少選擇一名學生',
            'student_attendances.*.required' => '請為每名學生選擇出勤狀態',
            'student_attendances.*.in' => '出勤狀態只能是：出席、缺席、遲到、請假',
            'notes.max' => '備註不能超過500字'
        ];
    }

    /**
     * 準備驗證資料
     */
    protected function prepareForValidation(): void
    {
        // 清理學生出勤資料，移除空值
        if ($this->has('student_attendances')) {
            $studentAttendances = $this->input('student_attendances');
            $cleanedAttendances = [];
            
            foreach ($studentAttendances as $studentId => $status) {
                if (!empty($status)) {
                    $cleanedAttendances[$studentId] = $status;
                }
            }
            
            $this->merge(['student_attendances' => $cleanedAttendances]);
        }
    }
}
