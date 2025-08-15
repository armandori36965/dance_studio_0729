<?php

namespace Modules\Shared\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 創建用戶 Command
 */
class CreateUserCommand implements Command
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $password,
        public readonly string $role = 'student',
        public readonly string $status = 'active'
    ) {}
}
