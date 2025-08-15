<?php

namespace Modules\Shared\Domain\Exceptions;

use Exception;

/**
 * 實體未找到異常
 */
class EntityNotFoundException extends Exception
{
    public function __construct(string $message = '實體未找到', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
