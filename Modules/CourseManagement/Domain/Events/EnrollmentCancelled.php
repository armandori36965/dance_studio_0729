<?php

namespace Modules\CourseManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\CourseManagement\Domain\ValueObjects\EnrollmentId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 報名取消事件
 */
class EnrollmentCancelled extends DomainEvent
{
    public function __construct(
        private readonly EnrollmentId $enrollmentId,
        private readonly CourseId $courseId,
        private readonly UserId $studentId,
        private readonly ?string $reason = null
    ) {
        parent::__construct();
    }

    /**
     * 獲取報名ID
     */
    public function getEnrollmentId(): EnrollmentId
    {
        return $this->enrollmentId;
    }

    /**
     * 獲取課程ID
     */
    public function getCourseId(): CourseId
    {
        return $this->courseId;
    }

    /**
     * 獲取學生ID
     */
    public function getStudentId(): UserId
    {
        return $this->studentId;
    }

    /**
     * 獲取取消原因
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'enrollment.cancelled';
    }

    /**
     * 獲取事件資料
     */
    public function getEventData(): array
    {
        return [
            'enrollment_id' => $this->enrollmentId->toString(),
            'course_id' => $this->courseId->toString(),
            'student_id' => $this->studentId->toString(),
            'reason' => $this->reason,
            'occurred_at' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
        ];
    }
}
