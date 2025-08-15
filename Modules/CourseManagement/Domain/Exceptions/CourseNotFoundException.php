<?php

namespace Modules\CourseManagement\Domain\Exceptions;

use Modules\Shared\Domain\Exceptions\DomainException;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;

/**
 * 課程未找到異常
 */
class CourseNotFoundException extends DomainException
{
    public function __construct(CourseId $courseId)
    {
        parent::__construct("課程未找到: {$courseId->toString()}");
    }
}
