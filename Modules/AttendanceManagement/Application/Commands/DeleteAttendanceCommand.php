<?php

namespace Modules\AttendanceManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;

/**
 * 刪除出勤記錄 Command
 */
class DeleteAttendanceCommand implements Command
{
    public function __construct(
        public readonly AttendanceId $attendanceId
    ) {}
}
