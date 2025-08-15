<?php

namespace Modules\CourseManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;

/**
 * 取得單一課程查詢
 */
class GetCourseQuery implements Query
{
    public function __construct(
        public readonly CourseId $courseId
    ) {}
}
