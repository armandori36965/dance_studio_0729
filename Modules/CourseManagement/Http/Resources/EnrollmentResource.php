<?php

namespace Modules\CourseManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CourseManagement\Domain\ValueObjects\EnrollmentId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\StudentId;
use Modules\Shared\Domain\Enums\EnrollmentStatus;

/**
 * 報名資源類別
 * 用於 API 回應格式化
 */
class EnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getId()->toString(),
            'course_id' => $this->resource->getCourseId()->toString(),
            'student_id' => $this->resource->getStudentId()->toString(),
            'enrolled_at' => $this->resource->getEnrolledAt()->format('Y-m-d H:i:s'),
            'status' => $this->resource->getStatus()->value,
            'status_display' => $this->resource->getStatus()->getDisplayName(),
            
            // 關聯資料（如果已載入）
            'course' => $this->whenLoaded('course', function () {
                return [
                    'id' => $this->resource->course->getId()->toString(),
                    'name' => $this->resource->course->getName()->value(),
                    'description' => $this->resource->course->getDescription(),
                    'price' => $this->resource->course->getPrice(),
                    'level' => $this->resource->course->getLevel(),
                ];
            }),
            'student' => $this->whenLoaded('student', function () {
                return [
                    'id' => $this->resource->student->id,
                    'name' => $this->resource->student->name,
                    'email' => $this->resource->student->email,
                ];
            }),
        ];
    }
}
