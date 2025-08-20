<?php

namespace Modules\Shared\Domain\Exceptions;

use Exception;

/**
 * 無效操作異常
 */
class InvalidOperationException extends Exception
{
    public function __construct(string $message = '無效的操作', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
