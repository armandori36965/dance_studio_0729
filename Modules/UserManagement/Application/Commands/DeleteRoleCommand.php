<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

/**
 * 刪除角色命令
 */
class DeleteRoleCommand implements Command
{
    public function __construct(
        private readonly RoleId $roleId
    ) {}

    public function getRoleId(): RoleId
    {
        return $this->roleId;
    }
}
