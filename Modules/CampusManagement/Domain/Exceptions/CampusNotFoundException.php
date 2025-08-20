<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;

/**
 * 校區不存在例外
 */
class CampusNotFoundException extends Exception
{
    public function __construct(string $message = '校區不存在', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
