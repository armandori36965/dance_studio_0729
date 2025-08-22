<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\RoleId;
use Modules\UserManagement\Domain\ValueObjects\RoleName;
use Modules\UserManagement\Domain\ValueObjects\RoleDisplayName;

class UpdateRoleCommand implements Command
{
    public function __construct(
        public readonly RoleId $roleId,
        public readonly RoleName $name,
        public readonly RoleDisplayName $displayName,
        public readonly ?string $description = null,
        public readonly array $permissions = []
    ) {}
}
