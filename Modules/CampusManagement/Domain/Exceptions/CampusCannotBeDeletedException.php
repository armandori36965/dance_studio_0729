<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 校區無法刪除異常
 */
class CampusCannotBeDeletedException extends Exception
{
    public function __construct(CampusId $campusId, string $message = null)
    {
        $message = $message ?? "校區 {$campusId->value()} 無法刪除";
        parent::__construct($message);
    }
}
