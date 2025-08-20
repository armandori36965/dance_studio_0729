<?php

namespace Modules\FinancialManagement\Domain\Entities;

use Modules\FinancialManagement\Domain\ValueObjects\PaymentId;
use Modules\FinancialManagement\Domain\ValueObjects\Amount;
use Modules\Shared\Domain\ValueObjects\UserId;
use DateTime;

/**
 * 發票實體
 */
class Invoice
{
    private int $id;
    private PaymentId $paymentId;
    private UserId $studentId;
    private Amount $amount;
    private string $invoiceNumber;
    private string $status;
    private DateTime $issueDate;
    private DateTime $dueDate;
    private ?string $notes;
    private DateTime $createdAt;
    private DateTime $updatedAt;

    public function __construct(
        PaymentId $paymentId,
        UserId $studentId,
        Amount $amount,
        string $invoiceNumber,
        DateTime $issueDate,
        DateTime $dueDate,
        ?string $notes = null
    ) {
        $this->paymentId = $paymentId;
        $this->studentId = $studentId;
        $this->amount = $amount;
        $this->invoiceNumber = $invoiceNumber;
        $this->status = 'pending';
        $this->issueDate = $issueDate;
        $this->dueDate = $dueDate;
        $this->notes = $notes;
        $this->createdAt = new DateTime();
        $this->updatedAt = new DateTime();
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPaymentId(): PaymentId
    {
        return $this->paymentId;
    }

    public function getStudentId(): UserId
    {
        return $this->studentId;
    }

    public function getAmount(): Amount
    {
        return $this->amount;
    }

    public function getInvoiceNumber(): string
    {
        return $this->invoiceNumber;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getIssueDate(): DateTime
    {
        return $this->issueDate;
    }

    public function getDueDate(): DateTime
    {
        return $this->dueDate;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTime
    {
        return $this->updatedAt;
    }

    // Business methods
    public function markAsPaid(): void
    {
        $this->status = 'paid';
        $this->updatedAt = new DateTime();
    }

    public function markAsOverdue(): void
    {
        $this->status = 'overdue';
        $this->updatedAt = new DateTime();
    }

    public function isOverdue(): bool
    {
        return $this->dueDate < new DateTime() && $this->status !== 'paid';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
