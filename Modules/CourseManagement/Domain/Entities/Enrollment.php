<?php

namespace Modules\CourseManagement\Domain\Entities;

use Modules\Shared\Domain\Entities\AggregateRoot;
use Modules\CourseManagement\Domain\ValueObjects\EnrollmentId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\Events\EnrollmentCreated;
use Modules\CourseManagement\Domain\Events\EnrollmentCancelled;
use Modules\CourseManagement\Domain\Exceptions\EnrollmentCannotBeCancelledException;
use Modules\Shared\Domain\Enums\EnrollmentStatus;

/**
 * 報名聚合根
 * 封裝報名的業務邏輯和狀態管理
 */
class Enrollment extends AggregateRoot
{
    private CourseId $courseId;
    private UserId $studentId;
    private EnrollmentStatus $status;
    private \DateTimeImmutable $enrolledAt;
    private ?\DateTimeImmutable $cancelledAt;
    private ?string $cancellationReason;

    private function __construct(
        EnrollmentId $id,
        CourseId $courseId,
        UserId $studentId
    ) {
        $this->setId($id);
        $this->courseId = $courseId;
        $this->studentId = $studentId;
        $this->status = EnrollmentStatus::ACTIVE;
        $this->enrolledAt = new \DateTimeImmutable();
        $this->cancelledAt = null;
        $this->cancellationReason = null;
    }

    /**
     * 創建新報名
     */
    public static function create(
        CourseId $courseId,
        UserId $studentId
    ): self {
        $enrollment = new self(
            EnrollmentId::generate(),
            $courseId,
            $studentId
        );

        $enrollment->recordEvent(new EnrollmentCreated(
            $enrollment->getId(),
            $enrollment->courseId,
            $enrollment->studentId
        ));

        return $enrollment;
    }

    /**
     * 取消報名
     */
    public function cancel(string $reason = null): void
    {
        if (!$this->canBeCancelled()) {
            throw new EnrollmentCannotBeCancelledException($this->getId());
        }

        $this->status = EnrollmentStatus::CANCELLED;
        $this->cancelledAt = new \DateTimeImmutable();
        $this->cancellationReason = $reason;

        $this->recordEvent(new EnrollmentCancelled(
            $this->getId(),
            $this->courseId,
            $this->studentId,
            $reason
        ));
    }

    /**
     * 檢查是否可以取消
     */
    public function canBeCancelled(): bool
    {
        return $this->status === EnrollmentStatus::ACTIVE;
    }

    /**
     * 檢查是否為活躍狀態
     */
    public function isActive(): bool
    {
        return $this->status === EnrollmentStatus::ACTIVE;
    }

    /**
     * 檢查是否已取消
     */
    public function isCancelled(): bool
    {
        return $this->status === EnrollmentStatus::CANCELLED;
    }

    // Getters
    public function getCourseId(): CourseId
    {
        return $this->courseId;
    }

    public function getStudentId(): UserId
    {
        return $this->studentId;
    }

    public function getStatus(): EnrollmentStatus
    {
        return $this->status;
    }

    public function getEnrolledAt(): \DateTimeImmutable
    {
        return $this->enrolledAt;
    }

    public function getCancelledAt(): ?\DateTimeImmutable
    {
        return $this->cancelledAt;
    }

    public function getCancellationReason(): ?string
    {
        return $this->cancellationReason;
    }
}
