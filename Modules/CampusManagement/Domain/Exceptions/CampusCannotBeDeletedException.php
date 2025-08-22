<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;

/**
 * 校區無法刪除例外
 */
class CampusCannotBeDeletedException extends Exception
{
    public function __construct($campusId)
    {
        parent::__construct("校區 {$campusId} 無法刪除");
    }
}
