<?php

namespace Modules\Shared\Domain\Exceptions;

use Exception;

/**
 * 驗證異常
 */
class ValidationException extends Exception
{
    public function __construct(string $message = '資料驗證失敗', int $code = 422, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
