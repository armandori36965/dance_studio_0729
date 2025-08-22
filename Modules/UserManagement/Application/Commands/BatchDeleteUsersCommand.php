<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;

class BatchDeleteUsersCommand implements Command
{
    /**
     * @param array<int> $userIds 用戶ID列表
     */
    public function __construct(
        public readonly array $userIds
    ) {}
}
