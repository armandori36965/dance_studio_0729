<?php

namespace Modules\SystemAdministration\Application\Commands;

use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 創建備份命令
 */
class CreateBackupCommand
{
    public function __construct(
        public readonly string $name,
        public readonly string $type,
        public readonly UserId $createdBy
    ) {}
}


