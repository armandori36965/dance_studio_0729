<?php

namespace Modules\Reporting\Application\DTOs;

use DateTime;

/**
 * 報表資料傳輸物件
 */
class ReportDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $type,
        public readonly array $parameters,
        public readonly string $status,
        public readonly ?string $filePath,
        public readonly int $generatedBy,
        public readonly DateTime $generatedAt,
        public readonly ?DateTime $completedAt
    ) {}

    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            type: $data['type'],
            parameters: $data['parameters'] ?? [],
            status: $data['status'],
            filePath: $data['file_path'] ?? null,
            generatedBy: $data['generated_by'],
            generatedAt: new DateTime($data['generated_at']),
            completedAt: isset($data['completed_at']) ? new DateTime($data['completed_at']) : null
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'parameters' => $this->parameters,
            'status' => $this->status,
            'file_path' => $this->filePath,
            'generated_by' => $this->generatedBy,
            'generated_at' => $this->generatedAt->format('Y-m-d H:i:s'),
            'completed_at' => $this->completedAt?->format('Y-m-d H:i:s'),
        ];
    }
}


