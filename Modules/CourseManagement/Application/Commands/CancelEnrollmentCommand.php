<?php

namespace Modules\CourseManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 取消報名命令
 */
class CancelEnrollmentCommand implements Command
{
    public function __construct(
        public readonly CourseId $courseId,
        public readonly UserId $studentId
    ) {}
}
