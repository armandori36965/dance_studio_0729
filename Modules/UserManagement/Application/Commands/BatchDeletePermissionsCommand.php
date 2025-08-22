<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;

/**
 * 批量刪除權限命令
 */
class BatchDeletePermissionsCommand implements Command
{
    public function __construct(
        private readonly array $permissionIds
    ) {}

    public function getPermissionIds(): array
    {
        return $this->permissionIds;
    }
}
