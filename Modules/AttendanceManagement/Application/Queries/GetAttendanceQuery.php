<?php

namespace Modules\AttendanceManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;

/**
 * 取得出勤記錄 Query
 */
class GetAttendanceQuery implements Query
{
    public function __construct(
        public readonly AttendanceId $attendanceId
    ) {}
}
