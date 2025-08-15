<?php

namespace Modules\AttendanceManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 出勤記錄 API Resource
 */
class AttendanceResource extends JsonResource
{
    /**
     * 轉換資源為陣列
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student' => [
                'id' => $this->student->id ?? null,
                'name' => $this->student->name ?? null,
                'email' => $this->student->email ?? null,
            ],
            'course' => [
                'id' => $this->course->id ?? null,
                'name' => $this->course->name ?? null,
                'description' => $this->course->description ?? null,
            ],
            'attendance_date' => $this->attendance_date->format('Y-m-d'),
            'status' => $this->status,
            'status_text' => $this->status_text,
            'status_class' => $this->status_class,
            'check_in_time' => $this->check_in_time?->format('H:i:s'),
            'check_out_time' => $this->check_out_time?->format('H:i:s'),
            'notes' => $this->notes,
            'recorder' => [
                'id' => $this->recorder->id ?? null,
                'name' => $this->recorder->name ?? null,
            ],
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
