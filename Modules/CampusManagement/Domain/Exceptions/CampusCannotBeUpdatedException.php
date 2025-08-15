<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 校區無法更新異常
 */
class CampusCannotBeUpdatedException extends Exception
{
    public function __construct(CampusId $campusId, string $message = null)
    {
        $message = $message ?? "校區 {$campusId->value()} 無法更新";
        parent::__construct($message);
    }
}
