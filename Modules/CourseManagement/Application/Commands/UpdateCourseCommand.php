<?php

namespace Modules\CourseManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;

/**
 * 更新課程命令
 */
class UpdateCourseCommand implements Command
{
    public function __construct(
        public readonly CourseId $courseId,
        public readonly CourseName $name,
        public readonly ?string $description,
        public readonly TeacherId $teacherId,
        public readonly CampusId $campusId,
        public readonly int $maxStudents,
        public readonly float $price,
        public readonly int $durationMinutes,
        public readonly string $level
    ) {}
}
