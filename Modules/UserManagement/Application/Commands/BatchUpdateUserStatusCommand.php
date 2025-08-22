<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\Enums\UserStatus;

class BatchUpdateUserStatusCommand implements Command
{
    /**
     * @param array<int> $userIds 用戶ID列表
     * @param UserStatus $status 新狀態
     */
    public function __construct(
        public readonly array $userIds,
        public readonly UserStatus $status
    ) {}
}
