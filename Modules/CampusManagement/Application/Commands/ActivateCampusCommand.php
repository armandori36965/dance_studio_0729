<?php

namespace Modules\CampusManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 啟用校區命令
 */
class ActivateCampusCommand implements Command
{
    public function __construct(
        public readonly CampusId $campusId
    ) {}
}
