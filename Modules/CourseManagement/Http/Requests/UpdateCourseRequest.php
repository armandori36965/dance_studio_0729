<?php

namespace Modules\CourseManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * 更新課程請求驗證
 */
class UpdateCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('coursemanagement.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'teacher_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
            'campus_id' => ['sometimes', 'required', 'uuid', 'exists:campuses,id'],
            'max_students' => ['sometimes', 'required', 'integer', 'min:1', 'max:100'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999.99'],
            'duration_minutes' => ['sometimes', 'required', 'integer', 'min:30', 'max:480'],
            'level' => ['sometimes', 'required', 'string', Rule::in(['beginner', 'intermediate', 'advanced'])],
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
            'name.required' => '課程名稱為必填項目',
            'name.max' => '課程名稱不能超過255個字元',
            'description.max' => '課程描述不能超過1000個字元',
            'teacher_id.required' => '教師為必填項目',
            'teacher_id.exists' => '選擇的教師不存在',
            'campus_id.required' => '校區為必填項目',
            'campus_id.exists' => '選擇的校區不存在',
            'max_students.required' => '最大學生數為必填項目',
            'max_students.min' => '最大學生數至少為1人',
            'max_students.max' => '最大學生數不能超過100人',
            'price.required' => '課程價格為必填項目',
            'price.min' => '課程價格不能為負數',
            'price.max' => '課程價格不能超過999,999.99',
            'duration_minutes.required' => '課程時長為必填項目',
            'duration_minutes.min' => '課程時長至少為30分鐘',
            'duration_minutes.max' => '課程時長不能超過8小時',
            'level.required' => '課程等級為必填項目',
            'level.in' => '課程等級必須為初級、中級或高級',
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
            'name' => '課程名稱',
            'description' => '課程描述',
            'teacher_id' => '教師',
            'campus_id' => '校區',
            'max_students' => '最大學生數',
            'price' => '課程價格',
            'duration_minutes' => '課程時長',
            'level' => '課程等級',
        ];
    }
}
