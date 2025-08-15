<?php

namespace Modules\Shared\Domain\Exceptions;

/**
 * 具體的領域異常實現
 * 用於測試和實際業務場景
 */
class ConcreteDomainException extends DomainException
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
