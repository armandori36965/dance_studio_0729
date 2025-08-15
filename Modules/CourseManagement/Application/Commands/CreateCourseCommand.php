<?php

namespace Modules\CourseManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;

/**
 * 創建課程 Command
 */
class CreateCourseCommand implements Command
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly TeacherId $teacherId,
        public readonly CampusId $campusId,
        public readonly int $maxStudents,
        public readonly float $price,
        public readonly int $durationMinutes,
        public readonly string $level
    ) {}
}
