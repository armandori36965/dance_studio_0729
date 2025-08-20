<?php

namespace Modules\FinancialManagement\Domain\Exceptions;

use Exception;

/**
 * 付款找不到例外
 */
class PaymentNotFoundException extends Exception
{
    public function __construct(string $message = '付款不存在')
    {
        parent::__construct($message);
    }
}
