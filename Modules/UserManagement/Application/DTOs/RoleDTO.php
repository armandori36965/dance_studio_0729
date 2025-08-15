<?php

namespace Modules\UserManagement\Application\DTOs;

use Modules\Shared\Domain\ValueObjects\RoleId;
use Modules\UserManagement\Domain\Entities\Role;

/**
 * 角色資料傳輸物件
 */
class RoleDTO
{
    public function __construct(
        public readonly RoleId $id,
        public readonly string $name,
        public readonly string $displayName,
        public readonly ?string $description,
        public readonly array $permissions,
        public readonly int $usersCount,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt
    ) {}

    /**
     * 從實體創建 DTO
     */
    public static function fromEntity(Role $role): self
    {
        return new self(
            id: $role->id(),
            name: $role->name(),
            displayName: $role->displayName(),
            description: $role->description(),
            permissions: $role->permissions(),
            usersCount: 0, // 需要從外部傳入
            createdAt: $role->createdAt(),
            updatedAt: $role->updatedAt()
        );
    }

    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: new RoleId($data['id']),
            name: $data['name'],
            displayName: $data['display_name'] ?? $data['name'],
            description: $data['description'] ?? null,
            permissions: $data['permissions'] ?? [],
            usersCount: $data['users_count'] ?? 0,
            createdAt: new \DateTimeImmutable($data['created_at']),
            updatedAt: new \DateTimeImmutable($data['updated_at'])
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id->toString(),
            'name' => $this->name,
            'display_name' => $this->displayName,
            'description' => $this->description,
            'permissions' => $this->permissions,
            'users_count' => $this->usersCount,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * 轉換為 JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray());
    }
}
