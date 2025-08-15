<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;

/**
 * 校區ID無效異常
 */
class InvalidCampusIdException extends Exception
{
    public function __construct(string $message = '校區ID無效')
    {
        parent::__construct($message);
    }
}
