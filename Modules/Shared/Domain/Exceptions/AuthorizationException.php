<?php

namespace Modules\Shared\Domain\Exceptions;

use Exception;

/**
 * 授權異常
 */
class AuthorizationException extends Exception
{
    public function __construct(string $message = '無權執行此操作', int $code = 403, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
