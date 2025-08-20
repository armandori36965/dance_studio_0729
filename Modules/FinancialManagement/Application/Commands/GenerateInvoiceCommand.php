<?php

namespace Modules\FinancialManagement\Application\Commands;

use Modules\FinancialManagement\Domain\ValueObjects\Amount;
use Modules\Shared\Domain\ValueObjects\UserId;
use DateTime;

/**
 * 生成發票命令
 */
class GenerateInvoiceCommand
{
    public function __construct(
        public readonly UserId $studentId,
        public readonly Amount $amount,
        public readonly string $description,
        public readonly DateTime $dueDate,
        public readonly ?string $notes = null
    ) {}
}
