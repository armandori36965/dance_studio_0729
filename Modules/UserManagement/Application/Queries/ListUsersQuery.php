<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\Shared\Domain\Enums\UserStatus;

/**
 * 列出用戶查詢
 */
class ListUsersQuery implements Query
{
    public function __construct(
        public readonly int $limit = 100,
        public readonly int $offset = 0,
        public readonly ?RoleId $roleId = null,
        public readonly ?UserStatus $status = null,
        public readonly ?string $search = null
    ) {}

    /**
     * 從陣列創建查詢
     */
    public static function fromArray(array $data): self
    {
        return new self(
            limit: $data['limit'] ?? 100,
            offset: $data['offset'] ?? 0,
            roleId: isset($data['role_id']) ? RoleId::fromString($data['role_id']) : null,
            status: isset($data['status']) ? UserStatus::from($data['status']) : null,
            search: $data['search'] ?? null
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'limit' => $this->limit,
            'offset' => $this->offset,
            'role_id' => $this->roleId?->toString(),
            'status' => $this->status?->value,
            'search' => $this->search
        ];
    }
}
