<?php

namespace Modules\FinancialManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;
use Modules\FinancialManagement\Domain\ValueObjects\Amount;

/**
 * 更新付款命令
 */
class UpdatePaymentCommand implements Command
{
    public function __construct(
        public readonly PaymentId $paymentId,
        public readonly ?Amount $amount = null,
        public readonly ?string $paymentMethod = null,
        public readonly ?string $status = null,
        public readonly ?string $transactionId = null,
        public readonly ?string $notes = null
    ) {}
}
