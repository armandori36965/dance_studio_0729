<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

class BatchAssignRoleCommand implements Command
{
    /**
     * @param array<int> $userIds 用戶ID列表
     * @param RoleId $roleId 角色ID
     */
    public function __construct(
        public readonly array $userIds,
        public readonly RoleId $roleId
    ) {}
}
