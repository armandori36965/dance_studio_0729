<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;

/**
 * 批量刪除角色命令
 */
class BatchDeleteRolesCommand implements Command
{
    public function __construct(
        private readonly array $roleIds
    ) {}

    public function getRoleIds(): array
    {
        return $this->roleIds;
    }
}
