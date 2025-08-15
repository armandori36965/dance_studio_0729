<?php

namespace Modules\CourseManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\Enums\CourseStatus;

/**
 * 課程狀態變更事件
 */
class CourseStatusChanged extends DomainEvent
{
    public function __construct(
        private readonly CourseId $courseId,
        private readonly CourseStatus $oldStatus,
        private readonly CourseStatus $newStatus
    ) {
        parent::__construct();
    }

    /**
     * 取得課程ID
     */
    public function getCourseId(): CourseId
    {
        return $this->courseId;
    }

    /**
     * 取得舊狀態
     */
    public function getOldStatus(): CourseStatus
    {
        return $this->oldStatus;
    }

    /**
     * 取得新狀態
     */
    public function getNewStatus(): CourseStatus
    {
        return $this->newStatus;
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'course.status_changed';
    }

    /**
     * 獲取事件資料
     */
    public function getEventData(): array
    {
        return [
            'course_id' => $this->courseId->toString(),
            'old_status' => $this->oldStatus->value,
            'new_status' => $this->newStatus->value,
            'occurred_on' => $this->getOccurredOn()->format('Y-m-d H:i:s')
        ];
    }
}
