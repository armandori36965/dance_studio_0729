<?php

namespace Modules\AttendanceManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Carbon\Carbon;

/**
 * 批次標記出勤 Command
 */
class BatchMarkAttendanceCommand implements Command
{
    public function __construct(
        public readonly CourseId $courseId,
        public readonly Carbon $attendanceDate,
        public readonly array $studentAttendances, // [studentId => status]
        public readonly UserId $recordedBy
    ) {}
}
