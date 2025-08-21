<?php

namespace Modules\Reporting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 生成報表請求驗證
 */
class GenerateReportRequest extends FormRequest
{
    /**
     * 確定用戶是否有權限進行此請求
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * 獲取驗證規則
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:course,attendance,financial,user',
            'parameters' => 'sometimes|array',
            'parameters.start_date' => 'sometimes|date',
            'parameters.end_date' => 'sometimes|date|after_or_equal:parameters.start_date',
            'parameters.campus_id' => 'sometimes|integer|exists:campuses,id',
            'parameters.course_id' => 'sometimes|integer|exists:courses,id',
            'parameters.user_id' => 'sometimes|integer|exists:users,id',
        ];
    }

    /**
     * 獲取自定義錯誤訊息
     */
    public function messages(): array
    {
        return [
            'name.required' => '報表名稱是必填的',
            'name.max' => '報表名稱不能超過 255 個字符',
            'type.required' => '報表類型是必填的',
            'type.in' => '報表類型必須是有效的類型',
            'parameters.start_date.date' => '開始日期格式不正確',
            'parameters.end_date.date' => '結束日期格式不正確',
            'parameters.end_date.after_or_equal' => '結束日期必須大於或等於開始日期',
        ];
    }
}


