<?php

namespace Modules\CourseManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;

/**
 * 排課命令
 */
class ScheduleCourseCommand implements Command
{
    public function __construct(
        public readonly CourseId $courseId,
        public readonly Schedule $schedule
    ) {}
}
