<?php

namespace Modules\AttendanceManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;

/**
 * 出勤標記事件
 */
class AttendanceMarked extends DomainEvent
{
    public function __construct(
        private readonly AttendanceId $attendanceId,
        private readonly UserId $studentId,
        private readonly CourseId $courseId,
        private readonly string $status,
        private readonly UserId $recordedBy
    ) {
        parent::__construct();
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'attendance.marked';
    }

    /**
     * 獲取出勤 ID
     */
    public function getAttendanceId(): AttendanceId
    {
        return $this->attendanceId;
    }

    /**
     * 獲取學生 ID
     */
    public function getStudentId(): UserId
    {
        return $this->studentId;
    }

    /**
     * 獲取課程 ID
     */
    public function getCourseId(): CourseId
    {
        return $this->courseId;
    }

    /**
     * 獲取出勤狀態
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * 獲取記錄人員 ID
     */
    public function getRecordedBy(): UserId
    {
        return $this->recordedBy;
    }
}
