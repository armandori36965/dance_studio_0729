<?php

namespace Modules\Shared\Application\DTOs;

/**
 * 通知 DTO
 */
class NotificationDTO extends BaseDTO
{
    public function __construct(
        public readonly string $type,
        public readonly string $message,
        public readonly string $title,
        public readonly ?string $userId = null,
        public readonly ?string $email = null,
        public readonly array $data = [],
        public readonly ?string $sentAt = null,
        public readonly ?string $queuedAt = null,
        public readonly string $status = 'pending'
    ) {}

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
            'sent_at' => $this->sentAt,
            'queued_at' => $this->queuedAt,
            'status' => $this->status,
        ];
    }

    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): static
    {
        return new static(
            type: $data['type'],
            message: $data['message'],
            title: $data['title'],
            userId: $data['user_id'] ?? null,
            email: $data['email'] ?? null,
            data: $data['data'] ?? [],
            sentAt: $data['sent_at'] ?? null,
            queuedAt: $data['queued_at'] ?? null,
            status: $data['status'] ?? 'pending'
        );
    }

    /**
     * 創建成功通知
     */
    public static function success(string $message, string $title = '成功'): static
    {
        return new static('success', $message, $title);
    }

    /**
     * 創建錯誤通知
     */
    public static function error(string $message, string $title = '錯誤'): static
    {
        return new static('error', $message, $title);
    }

    /**
     * 創建警告通知
     */
    public static function warning(string $message, string $title = '警告'): static
    {
        return new static('warning', $message, $title);
    }

    /**
     * 創建資訊通知
     */
    public static function info(string $message, string $title = '資訊'): static
    {
        return new static('info', $message, $title);
    }
}
