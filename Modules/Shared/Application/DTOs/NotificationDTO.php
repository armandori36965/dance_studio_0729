<?php

namespace Modules\Shared\Application\DTOs;

/**
 * 通知資料傳輸物件
 */
class NotificationDTO
{
    public function __construct(
        public readonly string $type,
        public readonly string $message,
        public readonly string $title,
        public readonly ?string $userId = null,
        public readonly ?string $email = null,
        public readonly array $data = [],
        public readonly bool $isImmediate = true,
        public readonly ?string $createdAt = null
    ) {}

    /**
     * 從陣列建立 DTO
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'info',
            message: $data['message'] ?? '',
            title: $data['title'] ?? '',
            userId: $data['user_id'] ?? null,
            email: $data['email'] ?? null,
            data: $data['data'] ?? [],
            isImmediate: $data['is_immediate'] ?? true,
            createdAt: $data['created_at'] ?? now()->toISOString()
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'message' => $this->message,
            'title' => $this->title,
            'user_id' => $this->userId,
            'email' => $this->email,
            'data' => $this->data,
            'is_immediate' => $this->isImmediate,
            'created_at' => $this->createdAt,
        ];
    }
}
