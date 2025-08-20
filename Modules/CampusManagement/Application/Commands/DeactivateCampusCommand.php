<?php

namespace Modules\CampusManagement\Application\Commands;

use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 停用校區命令
 */
class DeactivateCampusCommand
{
    public function __construct(
        public readonly CampusId $campusId
    ) {}
}
