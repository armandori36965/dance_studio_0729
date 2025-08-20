<?php

namespace Modules\FinancialManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;

/**
 * 刪除付款命令
 */
class DeletePaymentCommand implements Command
{
    public function __construct(
        public readonly PaymentId $paymentId
    ) {}
}
