<?php

namespace Modules\FinancialManagement\Application\Queries;

use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;

/**
 * 取得付款查詢
 */
class GetPaymentQuery
{
    public function __construct(
        public readonly PaymentId $paymentId
    ) {}
}
