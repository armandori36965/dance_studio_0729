<?php

namespace Modules\CourseManagement\Domain\Entities;

use Modules\Shared\Domain\Entities\AggregateRoot;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;
use Modules\CourseManagement\Domain\Events\CourseCreated;
use Modules\CourseManagement\Domain\Events\CourseScheduled;
use Modules\CourseManagement\Domain\Events\CourseUpdated;
use Modules\CourseManagement\Domain\Events\CourseDeleted;
use Modules\CourseManagement\Domain\Exceptions\CourseCannotBeScheduledException;
use Modules\CourseManagement\Domain\Exceptions\CourseCannotBeUpdatedException;
use Modules\CourseManagement\Domain\Exceptions\CourseCannotBeDeletedException;
use Modules\Shared\Domain\Enums\CourseStatus;

/**
 * 課程聚合根
 * 封裝課程的業務邏輯和狀態管理
 */
class Course extends AggregateRoot
{
    private CourseName $name;
    private ?string $description;
    private TeacherId $teacherId;
    private CampusId $campusId;
    private int $maxStudents;
    private float $price;
    private int $durationMinutes;
    private string $level;
    private CourseStatus $status;
    private ?Schedule $schedule;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;

    private function __construct(
        CourseId $id,
        CourseName $name,
        ?string $description,
        TeacherId $teacherId,
        CampusId $campusId,
        int $maxStudents,
        float $price,
        int $durationMinutes,
        string $level
    ) {
        $this->setId($id);
        $this->name = $name;
        $this->description = $description;
        $this->teacherId = $teacherId;
        $this->campusId = $campusId;
        $this->maxStudents = $maxStudents;
        $this->price = $price;
        $this->durationMinutes = $durationMinutes;
        $this->level = $level;
        $this->status = CourseStatus::DRAFT;
        $this->schedule = null;
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * 創建新課程
     */
    public static function create(
        CourseName $name,
        ?string $description,
        TeacherId $teacherId,
        CampusId $campusId,
        int $maxStudents,
        float $price,
        int $durationMinutes,
        string $level
    ): self {
        $course = new self(
            CourseId::generate(),
            $name,
            $description,
            $teacherId,
            $campusId,
            $maxStudents,
            $price,
            $durationMinutes,
            $level
        );

        $course->recordEvent(new CourseCreated(
            $course->getId(),
            $course->name,
            $course->teacherId,
            $course->campusId
        ));

        return $course;
    }

    /**
     * 更新課程資訊
     */
    public function update(
        CourseName $name,
        ?string $description,
        TeacherId $teacherId,
        CampusId $campusId,
        int $maxStudents,
        float $price,
        int $durationMinutes,
        string $level
    ): void {
        if (!$this->canBeUpdated()) {
            throw new CourseCannotBeUpdatedException($this->getId());
        }

        $this->name = $name;
        $this->description = $description;
        $this->teacherId = $teacherId;
        $this->campusId = $campusId;
        $this->maxStudents = $maxStudents;
        $this->price = $price;
        $this->durationMinutes = $durationMinutes;
        $this->level = $level;
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new CourseUpdated($this->getId()));
    }

    /**
     * 排課
     */
    public function schedule(Schedule $schedule): void
    {
        if (!$this->canBeScheduled()) {
            throw new CourseCannotBeScheduledException($this->getId());
        }

        $this->schedule = $schedule;
        $this->status = CourseStatus::SCHEDULED;
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new CourseScheduled($this->getId(), $schedule));
    }

    /**
     * 取消排課
     */
    public function cancelSchedule(): void
    {
        if ($this->status !== CourseStatus::SCHEDULED) {
            throw new \InvalidArgumentException('只有已排課的課程才能取消排課');
        }

        $this->schedule = null;
        $this->status = CourseStatus::DRAFT;
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * 開始課程
     */
    public function start(): void
    {
        if ($this->status !== CourseStatus::SCHEDULED) {
            throw new \InvalidArgumentException('只有已排課的課程才能開始');
        }

        $this->status = CourseStatus::IN_PROGRESS;
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * 完成課程
     */
    public function complete(): void
    {
        if ($this->status !== CourseStatus::IN_PROGRESS) {
            throw new \InvalidArgumentException('只有進行中的課程才能完成');
        }

        $this->status = CourseStatus::COMPLETED;
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * 取消課程
     */
    public function cancel(): void
    {
        if (!in_array($this->status, [CourseStatus::SCHEDULED, CourseStatus::IN_PROGRESS])) {
            throw new \InvalidArgumentException('只有已排課或進行中的課程才能取消');
        }

        $this->status = CourseStatus::CANCELLED;
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * 刪除課程
     */
    public function delete(): void
    {
        if (!$this->canBeDeleted()) {
            throw new CourseCannotBeDeletedException($this->getId());
        }

        $this->status = CourseStatus::ARCHIVED;
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new CourseDeleted($this->getId()));
    }

    /**
     * 檢查是否可以排課
     */
    public function canBeScheduled(): bool
    {
        return $this->status === CourseStatus::DRAFT;
    }

    /**
     * 檢查是否可以更新
     */
    public function canBeUpdated(): bool
    {
        return in_array($this->status, [CourseStatus::DRAFT, CourseStatus::SCHEDULED]);
    }

    /**
     * 檢查是否可以刪除
     */
    public function canBeDeleted(): bool
    {
        return in_array($this->status, [CourseStatus::DRAFT, CourseStatus::CANCELLED, CourseStatus::COMPLETED]);
    }

    /**
     * 檢查課程是否已滿
     */
    public function isFull(): bool
    {
        // 這裡需要從外部注入學生數量，因為聚合根不應該直接查詢資料庫
        return false; // 暫時返回false，實際應該從外部傳入
    }

    // Getters
    public function getName(): CourseName
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getTeacherId(): TeacherId
    {
        return $this->teacherId;
    }

    public function getCampusId(): CampusId
    {
        return $this->campusId;
    }

    public function getMaxStudents(): int
    {
        return $this->maxStudents;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getDurationMinutes(): int
    {
        return $this->durationMinutes;
    }

    public function getLevel(): string
    {
        return $this->level;
    }

    public function getStatus(): CourseStatus
    {
        return $this->status;
    }

    public function getSchedule(): ?Schedule
    {
        return $this->schedule;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
