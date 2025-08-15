<?php

namespace Modules\CourseManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\StudentId;

/**
 * 取得課程報名查詢
 */
class GetEnrollmentsQuery implements Query
{
    public function __construct(
        public readonly ?CourseId $courseId = null,
        public readonly ?StudentId $studentId = null,
        public readonly ?string $status = null,
        public readonly int $perPage = 15
    ) {}
}
