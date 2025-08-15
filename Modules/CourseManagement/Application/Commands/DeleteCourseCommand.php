<?php

namespace Modules\CourseManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;

/**
 * 刪除課程命令
 */
class DeleteCourseCommand implements Command
{
    public function __construct(
        public readonly CourseId $courseId
    ) {}
}
