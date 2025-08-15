<?php

namespace Modules\AttendanceManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Carbon\Carbon;

/**
 * 列出出勤記錄 Query
 */
class ListAttendanceQuery implements Query
{
    public function __construct(
        public readonly ?UserId $studentId = null,
        public readonly ?CourseId $courseId = null,
        public readonly ?Carbon $startDate = null,
        public readonly ?Carbon $endDate = null,
        public readonly ?string $status = null,
        public readonly int $page = 1,
        public readonly int $perPage = 15
    ) {}
}
