<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\UserManagement\Domain\ValueObjects\PermissionId;

/**
 * 刪除權限命令
 */
class DeletePermissionCommand implements Command
{
    public function __construct(
        private readonly PermissionId $permissionId
    ) {}

    public function getPermissionId(): PermissionId
    {
        return $this->permissionId;
    }
}
