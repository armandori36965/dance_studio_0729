<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\UserManagement\Domain\ValueObjects\PermissionName;
use Modules\UserManagement\Domain\ValueObjects\PermissionDisplayName;

class CreatePermissionCommand implements Command
{
    public function __construct(
        public readonly PermissionName $name,
        public readonly PermissionDisplayName $displayName,
        public readonly string $guardName = 'web',
        public readonly ?string $description = null,
        public readonly ?string $module = null
    ) {}
}
