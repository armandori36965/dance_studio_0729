<?php

namespace Modules\CampusManagement\Application\DTOs;

use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 校區DTO
 * 用於應用層資料傳輸
 */
class CampusDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $address,
        public readonly string $phone,
        public readonly string $email,
        public readonly ?string $description,
        public readonly string $status,
        public readonly string $createdAt,
        public readonly string $updatedAt
    ) {}

    /**
     * 從實體創建DTO
     */
    public static function fromEntity(Campus $campus): self
    {
        return new self(
            id: $campus->id()->value(),
            name: $campus->name()->value(),
            address: $campus->address()->value(),
            phone: $campus->phone()->value(),
            email: $campus->email()->value(),
            description: $campus->description(),
            status: $campus->status(),
            createdAt: $campus->createdAt()->format('Y-m-d H:i:s'),
            updatedAt: $campus->updatedAt()->format('Y-m-d H:i:s')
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
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'description' => $this->description,
            'status' => $this->status,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
