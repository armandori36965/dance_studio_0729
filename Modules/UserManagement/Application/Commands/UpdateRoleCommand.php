<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\UserManagement\Domain\ValueObjects\RoleName;
use Modules\UserManagement\Domain\ValueObjects\RoleDisplayName;

/**
 * 更新角色命令
 */
class UpdateRoleCommand implements Command
{
    public function __construct(
        private readonly RoleId $roleId,
        private readonly RoleName $name,
        private readonly RoleDisplayName $displayName,
        private readonly ?string $description = null,
        private readonly array $permissionIds = []
    ) {}

    public function getRoleId(): RoleId
    {
        return $this->roleId;
    }

    public function getName(): RoleName
    {
        return $this->name;
    }

    public function getDisplayName(): RoleDisplayName
    {
        return $this->displayName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPermissionIds(): array
    {
        return $this->permissionIds;
    }
}
