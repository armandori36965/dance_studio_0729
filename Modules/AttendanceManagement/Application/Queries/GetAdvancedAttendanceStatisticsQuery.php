<?php

namespace Modules\AttendanceManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Carbon\Carbon;

/**
 * 進階出勤統計查詢
 */
class GetAdvancedAttendanceStatisticsQuery implements Query
{
    public function __construct(
        public readonly ?CourseId $courseId = null,
        public readonly ?UserId $studentId = null,
        public readonly ?Carbon $startDate = null,
        public readonly ?Carbon $endDate = null,
        public readonly string $groupBy = 'course',
        public readonly string $timeRange = 'month', // day, week, month, quarter, year
        public readonly bool $includeTrends = true,
        public readonly bool $includeComparisons = true
    ) {}
}
