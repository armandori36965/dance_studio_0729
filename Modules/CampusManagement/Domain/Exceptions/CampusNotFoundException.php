<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 校區未找到異常
 */
class CampusNotFoundException extends Exception
{
    public function __construct(CampusId $campusId, string $message = null)
    {
        $message = $message ?? "校區 {$campusId->value()} 未找到";
        parent::__construct($message);
    }
}
