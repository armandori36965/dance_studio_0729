<?php

namespace Modules\Shared\Domain\Exceptions;

/**
 * 通知相關異常
 */
class NotificationException extends DomainException
{
    public function __construct(
        string $message = '',
        string $errorCode = '',
        array $details = [],
        int $code = 0,
        ?\Exception $previous = null
    ) {
        parent::__construct($message, $errorCode, $details, $code, $previous);
    }
}
