<?php

namespace Modules\AttendanceManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Carbon\Carbon;

/**
 * 出勤統計查詢
 */
class GetAttendanceStatisticsQuery implements Query
{
    public function __construct(
        public readonly ?CourseId $courseId = null,
        public readonly ?UserId $studentId = null,
        public readonly ?Carbon $startDate = null,
        public readonly ?Carbon $endDate = null,
        public readonly string $groupBy = 'course'
    ) {}
}
