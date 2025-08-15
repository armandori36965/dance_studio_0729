<?php

namespace Modules\CourseManagement\Application\DTOs;

use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;
use Modules\Shared\Domain\Enums\CourseStatus;

/**
 * 課程資料傳輸物件
 */
class CourseDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly int $teacherId,
        public readonly int $campusId,
        public readonly int $maxStudents,
        public readonly float $price,
        public readonly int $durationMinutes,
        public readonly string $level,
        public readonly string $status,
        public readonly ?array $schedule,
        public readonly string $createdAt,
        public readonly string $updatedAt
    ) {}

    /**
     * 從實體創建DTO
     */
    public static function fromEntity(Course $course): self
    {
        return new self(
            id: $course->getId()->toString(),
            name: $course->getName()->value(),
            description: $course->getDescription(),
            teacherId: $course->getTeacherId()->value(),
            campusId: $course->getCampusId()->value(),
            maxStudents: $course->getMaxStudents(),
            price: $course->getPrice(),
            durationMinutes: $course->getDurationMinutes(),
            level: $course->getLevel(),
            status: $course->getStatus()->value,
            schedule: $course->getSchedule()?->toArray(),
            createdAt: $course->getCreatedAt()->format('Y-m-d H:i:s'),
            updatedAt: $course->getUpdatedAt()->format('Y-m-d H:i:s')
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'teacher_id' => $this->teacherId,
            'campus_id' => $this->campusId,
            'max_students' => $this->maxStudents,
            'price' => $this->price,
            'duration_minutes' => $this->durationMinutes,
            'level' => $this->level,
            'status' => $this->status,
            'schedule' => $this->schedule,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt
        ];
    }
}
