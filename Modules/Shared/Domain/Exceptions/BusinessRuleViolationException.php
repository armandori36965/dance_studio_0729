<?php

namespace Modules\Shared\Domain\Exceptions;

/**
 * 業務規則違反異常
 * 當業務規則被違反時拋出此異常
 */
class BusinessRuleViolationException extends DomainException
{
    public function __construct(
        string $message = '業務規則違反',
        string $errorCode = 'BUSINESS_RULE_VIOLATION',
        array $details = [],
        int $code = 400
    ) {
        parent::__construct($message, $errorCode, $details, $code);
    }
}
