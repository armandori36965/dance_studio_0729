<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;

/**
 * 校區名稱無效異常
 */
class InvalidCampusNameException extends Exception
{
    public function __construct(string $message = '校區名稱無效')
    {
        parent::__construct($message);
    }
}
