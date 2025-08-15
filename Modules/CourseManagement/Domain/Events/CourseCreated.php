<?php

namespace Modules\CourseManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;

/**
 * 課程創建事件
 */
class CourseCreated extends DomainEvent
{
    public function __construct(
        private readonly CourseId $courseId,
        private readonly CourseName $courseName,
        private readonly TeacherId $teacherId,
        private readonly CampusId $campusId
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
     * 獲取課程名稱
     */
    public function getCourseName(): CourseName
    {
        return $this->courseName;
    }

    /**
     * 獲取教師ID
     */
    public function getTeacherId(): TeacherId
    {
        return $this->teacherId;
    }

    /**
     * 獲取校區ID
     */
    public function getCampusId(): CampusId
    {
        return $this->campusId;
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'course.created';
    }

    /**
     * 獲取事件資料
     */
    public function getEventData(): array
    {
        return [
            'course_id' => $this->courseId->toString(),
            'course_name' => $this->courseName->value(),
            'teacher_id' => $this->teacherId->value(),
            'campus_id' => $this->campusId->value(),
            'occurred_on' => $this->getOccurredOn()->format('Y-m-d H:i:s')
        ];
    }
}
