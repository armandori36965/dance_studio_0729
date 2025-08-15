<?php

namespace Modules\CourseManagement\Application\Queries;

use Modules\Shared\Application\Query;

/**
 * 查詢課程 Query
 */
class GetCoursesQuery implements Query
{
    public function __construct(
        public readonly ?string $status = null,
        public readonly ?string $level = null,
        public readonly ?int $teacherId = null,
        public readonly ?int $campusId = null,
        public readonly int $perPage = 15
    ) {}
}
