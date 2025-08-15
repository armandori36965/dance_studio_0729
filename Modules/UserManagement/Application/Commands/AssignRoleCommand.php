<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

/**
 * 分配角色命令
 */
class AssignRoleCommand implements Command
{
    public function __construct(
        public readonly UserId $userId,
        public readonly RoleId $roleId
    ) {}

    /**
     * 從陣列創建命令
     */
    public static function fromArray(array $data): self
    {
        return new self(
            userId: new UserId($data['user_id']),
            roleId: RoleId::fromString($data['role_id'])
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'user_id' => $this->userId->toString(),
            'role_id' => $this->roleId->toString()
        ];
    }
}
