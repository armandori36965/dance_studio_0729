<?php

namespace Modules\FinancialManagement\Application\Commands;

use Modules\FinancialManagement\Domain\ValueObjects\Amount;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 處理付款命令
 */
class ProcessPaymentCommand
{
    public function __construct(
        public readonly UserId $studentId,
        public readonly Amount $amount,
        public readonly string $paymentMethod,
        public readonly string $description,
        public readonly ?string $reference = null
    ) {}
}
