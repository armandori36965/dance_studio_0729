<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Modules\CampusManagement\Domain\Exceptions\CampusManagementException;

/**
 * 電話號碼無效異常
 */
class InvalidPhoneNumberException extends CampusManagementException
{
    public function __construct(
        string $message = '電話號碼無效',
        string $errorCode = 'INVALID_PHONE_NUMBER',
        array $context = []
    ) {
        parent::__construct($message, $errorCode, $context);
    }

}
