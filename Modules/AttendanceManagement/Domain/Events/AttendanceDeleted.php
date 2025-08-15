<?php

namespace Modules\AttendanceManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;

/**
 * 出勤記錄刪除事件
 */
class AttendanceDeleted implements DomainEvent
{
    public function __construct(
        public readonly AttendanceId $attendanceId
    ) {}

    /**
     * 取得事件名稱
     */
    public function eventName(): string
    {
        return 'attendance.deleted';
    }

    /**
     * 取得事件資料
     */
    public function eventData(): array
    {
        return [
            'attendance_id' => $this->attendanceId->value(),
            'deleted_at' => now()->toISOString()
        ];
    }
}
