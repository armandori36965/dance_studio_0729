<?php

namespace Modules\CourseManagement\Domain\Exceptions;

use Modules\Shared\Domain\Exceptions\DomainException;

/**
 * 無效排課異常
 */
class InvalidScheduleException extends DomainException
{
    public function __construct(string $message = '排課資料無效')
    {
        parent::__construct($message);
    }
}
