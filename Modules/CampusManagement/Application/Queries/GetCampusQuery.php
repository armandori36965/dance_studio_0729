<?php

namespace Modules\CampusManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;

/**
 * 獲取校區查詢
 */
class GetCampusQuery implements Query
{
    public function __construct(
        public readonly CampusId $campusId
    ) {}
}
