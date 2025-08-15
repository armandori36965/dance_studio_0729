<?php

namespace Modules\AttendanceManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;
use Carbon\Carbon;

/**
 * 更新出勤 Command
 */
class UpdateAttendanceCommand implements Command
{
    public function __construct(
        public readonly AttendanceId $attendanceId,
        public readonly string $status,
        public readonly ?Carbon $checkInTime = null,
        public readonly ?Carbon $checkOutTime = null,
        public readonly ?string $notes = null
    ) {}
}
