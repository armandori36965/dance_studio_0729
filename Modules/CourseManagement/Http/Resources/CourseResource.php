<?php

namespace Modules\CourseManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;
use Modules\Shared\Domain\Enums\CourseStatus;

/**
 * 課程資源類別
 * 用於 API 回應格式化
 */
class CourseResource extends JsonResource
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
            'name' => $this->resource->getName()->value(),
            'description' => $this->resource->getDescription(),
            'teacher_id' => $this->resource->getTeacherId()->value(),
            'campus_id' => $this->resource->getCampusId()->toString(),
            'max_students' => $this->resource->getMaxStudents(),
            'price' => $this->resource->getPrice(),
            'duration_minutes' => $this->resource->getDurationMinutes(),
            'level' => $this->resource->getLevel(),
            'status' => $this->resource->getStatus()->value,
            'status_display' => $this->resource->getStatus()->getDisplayName(),
            'schedule' => $this->resource->getSchedule() ? [
                'start_time' => $this->resource->getSchedule()->getStartTime()->format('Y-m-d H:i:s'),
                'end_time' => $this->resource->getSchedule()->getEndTime()->format('Y-m-d H:i:s'),
                'day_of_week' => $this->resource->getSchedule()->getDayOfWeek(),
                'room' => $this->resource->getSchedule()->getRoom(),
            ] : null,
            'is_scheduled' => $this->resource->isScheduled(),
            'can_be_scheduled' => $this->resource->canBeScheduled(),
            'can_be_updated' => $this->resource->canBeUpdated(),
            'can_be_deleted' => $this->resource->canBeDeleted(),
            'created_at' => $this->resource->getCreatedAt()->format('Y-m-d H:i:s'),
            'updated_at' => $this->resource->getUpdatedAt()->format('Y-m-d H:i:s'),
            
            // 關聯資料（如果已載入）
            'teacher' => $this->whenLoaded('teacher', function () {
                return [
                    'id' => $this->resource->teacher->id,
                    'name' => $this->resource->teacher->name,
                    'email' => $this->resource->teacher->email,
                ];
            }),
            'campus' => $this->whenLoaded('campus', function () {
                return [
                    'id' => $this->resource->campus->id,
                    'name' => $this->resource->campus->name,
                    'address' => $this->resource->campus->address,
                ];
            }),
            'enrollments_count' => $this->when(isset($this->resource->enrollments_count), function () {
                return $this->resource->enrollments_count;
            }),
        ];
    }
}
