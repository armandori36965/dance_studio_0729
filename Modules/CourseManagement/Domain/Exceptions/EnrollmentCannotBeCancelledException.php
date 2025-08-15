<?php

namespace Modules\CourseManagement\Domain\Exceptions;

use Modules\CourseManagement\Domain\ValueObjects\EnrollmentId;
use Modules\Shared\Domain\Exceptions\DomainException;

/**
 * 報名無法取消異常
 */
class EnrollmentCannotBeCancelledException extends DomainException
{
    public function __construct(EnrollmentId $enrollmentId)
    {
        parent::__construct("報名 {$enrollmentId->toString()} 無法取消，可能已經取消或課程已開始");
    }
}
