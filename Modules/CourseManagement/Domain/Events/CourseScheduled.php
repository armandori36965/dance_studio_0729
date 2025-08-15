<?php

namespace Modules\CourseManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;

/**
 * 課程排課事件
 */
class CourseScheduled extends DomainEvent
{
    public function __construct(
        private readonly CourseId $courseId,
        private readonly Schedule $schedule
    ) {
        parent::__construct();
    }

    /**
     * 獲取課程ID
     */
    public function getCourseId(): CourseId
    {
        return $this->courseId;
    }

    /**
     * 獲取排課資訊
     */
    public function getSchedule(): Schedule
    {
        return $this->schedule;
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'course.scheduled';
    }

    /**
     * 獲取事件資料
     */
    public function getEventData(): array
    {
        return [
            'course_id' => $this->courseId->toString(),
            'schedule' => $this->schedule->toArray(),
            'occurred_on' => $this->getOccurredOn()->format('Y-m-d H:i:s')
        ];
    }
}
