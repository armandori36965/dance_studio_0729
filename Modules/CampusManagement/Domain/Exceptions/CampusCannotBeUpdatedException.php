<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;

/**
 * 校區無法更新例外
 */
class CampusCannotBeUpdatedException extends Exception
{
    public function __construct($campusId)
    {
        parent::__construct("校區 {$campusId} 無法更新");
    }
}
