<?php

namespace Modules\CourseManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;

/**
 * 課程更新事件
 */
class CourseUpdated extends DomainEvent
{
    public function __construct(
        private readonly CourseId $courseId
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
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'course.updated';
    }

    /**
     * 獲取事件資料
     */
    public function getEventData(): array
    {
        return [
            'course_id' => $this->courseId->toString(),
            'occurred_on' => $this->getOccurredOn()->format('Y-m-d H:i:s')
        ];
    }
}
