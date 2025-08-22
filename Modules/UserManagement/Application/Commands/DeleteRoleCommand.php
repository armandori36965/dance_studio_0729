<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\RoleId;

class DeleteRoleCommand implements Command
{
    public function __construct(
        public readonly RoleId $roleId
    ) {}
}
