<?php

namespace Modules\AttendanceManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Carbon\Carbon;

/**
 * 標記出勤 Command
 */
class MarkAttendanceCommand implements Command
{
    public function __construct(
        public readonly UserId $studentId,
        public readonly CourseId $courseId,
        public readonly Carbon $attendanceDate,
        public readonly string $status,
        public readonly ?Carbon $checkInTime = null,
        public readonly ?Carbon $checkOutTime = null,
        public readonly ?string $notes = null,
        public readonly UserId $recordedBy
    ) {}
}
