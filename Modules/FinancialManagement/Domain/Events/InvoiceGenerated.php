<?php

namespace Modules\FinancialManagement\Domain\Events;

use Modules\FinancialManagement\Domain\Entities\Invoice;
use DateTime;

/**
 * 發票生成事件
 */
class InvoiceGenerated
{
    public function __construct(
        public readonly Invoice $invoice,
        public readonly DateTime $generatedAt
    ) {}

    public function getInvoice(): Invoice
    {
        return $this->invoice;
    }

    public function getGeneratedAt(): DateTime
    {
        return $this->generatedAt;
    }

    public function getInvoiceId(): int
    {
        return $this->invoice->getId();
    }

    public function getInvoiceNumber(): string
    {
        return $this->invoice->getInvoiceNumber();
    }

    public function getStudentId(): int
    {
        return $this->invoice->getStudentId()->getValue();
    }

    public function getAmount(): float
    {
        return $this->invoice->getAmount()->getValue();
    }

    public function getDueDate(): DateTime
    {
        return $this->invoice->getDueDate();
    }
}
