<?php

namespace Modules\CourseManagement\Application\DTOs;

use Modules\CourseManagement\Domain\Entities\Enrollment;
use Modules\CourseManagement\Domain\ValueObjects\EnrollmentId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 報名資料傳輸物件
 */
class EnrollmentDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $courseId,
        public readonly string $studentId,
        public readonly string $status,
        public readonly string $enrolledAt,
        public readonly ?string $cancelledAt = null,
        public readonly ?string $reason = null
    ) {}

    /**
     * 從實體創建 DTO
     */
    public static function fromEntity(Enrollment $enrollment): self
    {
        return new self(
            id: $enrollment->getId()->value(),
            courseId: $enrollment->getCourseId()->value(),
            studentId: $enrollment->getStudentId()->value(),
            status: $enrollment->getStatus()->value,
            enrolledAt: $enrollment->getEnrolledAt()->format('Y-m-d H:i:s'),
            cancelledAt: $enrollment->getCancelledAt()?->format('Y-m-d H:i:s'),
            reason: $enrollment->getCancellationReason()
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'course_id' => $this->courseId,
            'student_id' => $this->studentId,
            'status' => $this->status,
            'enrolled_at' => $this->enrolledAt,
            'cancelled_at' => $this->cancelledAt,
            'reason' => $this->reason,
        ];
    }
}
