<?php

namespace Modules\CourseManagement\Domain\Exceptions;

use Modules\Shared\Domain\Exceptions\DomainException;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;

/**
 * 課程無法更新異常
 */
class CourseCannotBeUpdatedException extends DomainException
{
    public function __construct(CourseId $courseId)
    {
        parent::__construct("課程無法更新: {$courseId->toString()}");
    }
}
