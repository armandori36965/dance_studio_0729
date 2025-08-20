<?php

namespace Modules\FinancialManagement\Domain\Events;

use Modules\FinancialManagement\Domain\Entities\Payment;
use DateTime;

/**
 * 付款處理事件
 */
class PaymentProcessed
{
    public function __construct(
        public readonly Payment $payment,
        public readonly DateTime $processedAt
    ) {}

    public function getPayment(): Payment
    {
        return $this->payment;
    }

    public function getProcessedAt(): DateTime
    {
        return $this->processedAt;
    }

    public function getPaymentId(): int
    {
        return $this->payment->getId();
    }

    public function getStudentId(): int
    {
        return $this->payment->getStudentId()->getValue();
    }

    public function getAmount(): float
    {
        return $this->payment->getAmount()->getValue();
    }

    public function getStatus(): string
    {
        return $this->payment->getStatus();
    }
}
