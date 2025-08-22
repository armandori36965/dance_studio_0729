<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;

class BatchCreatePermissionCommand implements Command
{
    /**
     * @param array<array{name: string, display_name: string, guard_name?: string, description?: string, module?: string}> $permissions
     */
    public function __construct(
        public readonly array $permissions
    ) {}
}
