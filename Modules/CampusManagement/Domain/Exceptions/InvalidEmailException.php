<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;

/**
 * Email無效異常
 */
class InvalidEmailException extends Exception
{
    public function __construct(string $message = 'Email無效')
    {
        parent::__construct($message);
    }
}
