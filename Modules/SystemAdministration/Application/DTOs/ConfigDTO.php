<?php

namespace Modules\SystemAdministration\Application\DTOs;

use DateTime;

/**
 * 配置資料傳輸物件
 */
class ConfigDTO
{
    public function __construct(
        public readonly string $key,
        public readonly string $value,
        public readonly string $type,
        public readonly string $description,
        public readonly bool $isEncrypted,
        public readonly int $updatedBy,
        public readonly DateTime $updatedAt
    ) {}

    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): self
    {
        return new self(
            key: $data['key'],
            value: $data['value'],
            type: $data['type'],
            description: $data['description'] ?? '',
            isEncrypted: $data['is_encrypted'] ?? false,
            updatedBy: $data['updated_by'],
            updatedAt: new DateTime($data['updated_at'])
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'value' => $this->value,
            'type' => $this->type,
            'description' => $this->description,
            'is_encrypted' => $this->isEncrypted,
            'updated_by' => $this->updatedBy,
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }
}


