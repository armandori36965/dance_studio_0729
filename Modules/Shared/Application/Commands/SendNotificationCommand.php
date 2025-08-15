<?php

namespace Modules\Shared\Application\Commands;

use Modules\Shared\Application\Command;

/**
 * 發送通知命令
 */
class SendNotificationCommand implements Command
{
    public function __construct(
        public readonly string $type, // success, error, warning, info
        public readonly string $message,
        public readonly string $title = '',
        public readonly ?string $userId = null,
        public readonly ?string $email = null,
        public readonly array $data = [],
        public readonly bool $isImmediate = true
    ) {}
}
