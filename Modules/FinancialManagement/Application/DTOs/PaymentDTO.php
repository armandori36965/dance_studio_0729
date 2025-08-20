<?php

namespace Modules\FinancialManagement\Application\DTOs;

use DateTime;

/**
 * 付款DTO
 */
class PaymentDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $studentId,
        public readonly float $amount,
        public readonly string $currency,
        public readonly string $paymentMethod,
        public readonly string $status,
        public readonly string $description,
        public readonly ?string $reference,
        public readonly DateTime $processedAt,
        public readonly DateTime $createdAt,
        public readonly DateTime $updatedAt
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            studentId: $data['student_id'],
            amount: $data['amount'],
            currency: $data['currency'],
            paymentMethod: $data['payment_method'],
            status: $data['status'],
            description: $data['description'],
            reference: $data['reference'] ?? null,
            processedAt: new DateTime($data['processed_at']),
            createdAt: new DateTime($data['created_at']),
            updatedAt: new DateTime($data['updated_at'])
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->studentId,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'payment_method' => $this->paymentMethod,
            'status' => $this->status,
            'description' => $this->description,
            'reference' => $this->reference,
            'processed_at' => $this->processedAt->format('Y-m-d H:i:s'),
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s')
        ];
    }
}
