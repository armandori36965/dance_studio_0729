<?php

namespace Modules\CampusManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 刪除校區命令
 */
class DeleteCampusCommand implements Command
{
    public function __construct(
        public readonly CampusId $campusId
    ) {}
}
