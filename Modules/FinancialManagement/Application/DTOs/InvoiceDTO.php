<?php

namespace Modules\FinancialManagement\Application\DTOs;

use DateTime;

/**
 * 發票DTO
 */
class InvoiceDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $paymentId,
        public readonly int $studentId,
        public readonly float $amount,
        public readonly string $currency,
        public readonly string $invoiceNumber,
        public readonly string $status,
        public readonly DateTime $issueDate,
        public readonly DateTime $dueDate,
        public readonly ?string $notes,
        public readonly DateTime $createdAt,
        public readonly DateTime $updatedAt
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            paymentId: $data['payment_id'],
            studentId: $data['student_id'],
            amount: $data['amount'],
            currency: $data['currency'],
            invoiceNumber: $data['invoice_number'],
            status: $data['status'],
            issueDate: new DateTime($data['issue_date']),
            dueDate: new DateTime($data['due_date']),
            notes: $data['notes'] ?? null,
            createdAt: new DateTime($data['created_at']),
            updatedAt: new DateTime($data['updated_at'])
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'payment_id' => $this->paymentId,
            'student_id' => $this->studentId,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'invoice_number' => $this->invoiceNumber,
            'status' => $this->status,
            'issue_date' => $this->issueDate->format('Y-m-d'),
            'due_date' => $this->dueDate->format('Y-m-d'),
            'notes' => $this->notes,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s')
        ];
    }
}
