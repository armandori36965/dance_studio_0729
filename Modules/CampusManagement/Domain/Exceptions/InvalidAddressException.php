<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;

/**
 * 地址無效異常
 */
class InvalidAddressException extends Exception
{
    public function __construct(string $message = '地址無效')
    {
        parent::__construct($message);
    }
}
