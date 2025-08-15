<?php

namespace Modules\Shared\Domain\Exceptions;

/**
 * 無效操作異常
 * 當嘗試執行無效操作時拋出此異常
 */
class InvalidOperationException extends DomainException
{
    public function __construct(
        string $message = '無效操作',
        string $errorCode = 'INVALID_OPERATION',
        array $details = [],
        int $code = 400
    ) {
        parent::__construct($message, $errorCode, $details, $code);
    }
}
