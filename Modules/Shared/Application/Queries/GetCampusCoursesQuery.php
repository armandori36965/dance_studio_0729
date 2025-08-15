<?php

namespace Modules\Shared\Application\Queries;

use Modules\Shared\Application\Query;

class GetCampusCoursesQuery implements Query
{
    public function __construct(
        public readonly ?int $campusId = null,
        public readonly int $limit = 10
    ) {}
}
