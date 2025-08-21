<?php

namespace Modules\SystemAdministration\Application\Commands;

use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 更新配置命令
 */
class UpdateConfigCommand
{
    public function __construct(
        public readonly string $key,
        public readonly string $value,
        public readonly UserId $updatedBy
    ) {}
}


