<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;

/**
 * 批量創建權限命令
 */
class BatchCreatePermissionsCommand implements Command
{
    public function __construct(
        private readonly string $module,
        private readonly array $permissions,
        private readonly string $guardName = 'web'
    ) {}

    public function getModule(): string
    {
        return $this->module;
    }

    public function getPermissions(): array
    {
        return $this->permissions;
    }

    public function getGuardName(): string
    {
        return $this->guardName;
    }
}
