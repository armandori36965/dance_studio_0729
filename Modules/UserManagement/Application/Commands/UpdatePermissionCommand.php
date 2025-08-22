<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\UserManagement\Domain\ValueObjects\PermissionId;
use Modules\UserManagement\Domain\ValueObjects\PermissionName;
use Modules\UserManagement\Domain\ValueObjects\PermissionDisplayName;

/**
 * 更新權限命令
 */
class UpdatePermissionCommand implements Command
{
    public function __construct(
        private readonly PermissionId $permissionId,
        private readonly PermissionName $name,
        private readonly PermissionDisplayName $displayName,
        private readonly ?string $description = null,
        private readonly string $module = 'general',
        private readonly string $guardName = 'web'
    ) {}

    public function getPermissionId(): PermissionId
    {
        return $this->permissionId;
    }

    public function getName(): PermissionName
    {
        return $this->name;
    }

    public function getDisplayName(): PermissionDisplayName
    {
        return $this->displayName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getModule(): string
    {
        return $this->module;
    }

    public function getGuardName(): string
    {
        return $this->guardName;
    }
}
