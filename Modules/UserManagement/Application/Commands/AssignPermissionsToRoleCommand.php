<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

/**
 * 分配權限給角色命令
 */
class AssignPermissionsToRoleCommand implements Command
{
    public function __construct(
        private readonly RoleId $roleId,
        private readonly array $permissionIds
    ) {}

    public function getRoleId(): RoleId
    {
        return $this->roleId;
    }

    public function getPermissionIds(): array
    {
        return $this->permissionIds;
    }
}
