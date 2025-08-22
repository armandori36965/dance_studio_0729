<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;

/**
 * 批量分配權限給角色命令
 */
class BatchAssignPermissionsToRolesCommand implements Command
{
    public function __construct(
        private readonly array $roleIds,
        private readonly array $permissionIds
    ) {}

    public function getRoleIds(): array
    {
        return $this->roleIds;
    }

    public function getPermissionIds(): array
    {
        return $this->permissionIds;
    }
}
