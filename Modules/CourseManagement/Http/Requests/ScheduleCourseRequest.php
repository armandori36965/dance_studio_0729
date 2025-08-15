<?php

namespace Modules\CourseManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * 排課請求驗證
 */
class ScheduleCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('coursemanagement.schedule');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'start_time' => ['required', 'date_format:Y-m-d H:i:s', 'after:now'],
            'end_time' => ['required', 'date_format:Y-m-d H:i:s', 'after:start_time'],
            'day_of_week' => ['required', 'integer', 'between:1,7'], // 1=週一, 7=週日
            'room' => ['required', 'string', 'max:100'],
            'recurring' => ['sometimes', 'boolean'],
            'recurring_weeks' => ['required_if:recurring,true', 'integer', 'min:1', 'max:52'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'start_time.required' => '開始時間為必填項目',
            'start_time.date_format' => '開始時間格式不正確',
            'start_time.after' => '開始時間必須在當前時間之後',
            'end_time.required' => '結束時間為必填項目',
            'end_time.date_format' => '結束時間格式不正確',
            'end_time.after' => '結束時間必須在開始時間之後',
            'day_of_week.required' => '星期為必填項目',
            'day_of_week.between' => '星期必須在1-7之間',
            'room.required' => '教室為必填項目',
            'room.max' => '教室名稱不能超過100個字元',
            'recurring_weeks.required_if' => '重複週數為必填項目',
            'recurring_weeks.min' => '重複週數至少為1週',
            'recurring_weeks.max' => '重複週數不能超過52週',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'start_time' => '開始時間',
            'end_time' => '結束時間',
            'day_of_week' => '星期',
            'room' => '教室',
            'recurring' => '重複排課',
            'recurring_weeks' => '重複週數',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // 如果沒有指定重複排課，設為false
        if (!$this->has('recurring')) {
            $this->merge(['recurring' => false]);
        }
    }
}
