<?php

namespace Modules\CourseManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\Shared\Domain\ValueObjects\TeacherId;

/**
 * 取得教師課程查詢
 */
class GetTeacherCoursesQuery implements Query
{
    public function __construct(
        public readonly TeacherId $teacherId,
        public readonly ?string $status = null,
        public readonly ?string $level = null,
        public readonly int $perPage = 15
    ) {}
}
