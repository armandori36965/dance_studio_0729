<?php

namespace Modules\FinancialManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\FinancialManagement\Domain\ValueObjects\Amount;

/**
 * 建立付款命令
 */
class CreatePaymentCommand implements Command
{
    public function __construct(
        public readonly UserId $userId,
        public readonly int $courseId,
        public readonly Amount $amount,
        public readonly string $paymentMethod,
        public readonly ?string $transactionId = null,
        public readonly ?string $notes = null
    ) {}
}
