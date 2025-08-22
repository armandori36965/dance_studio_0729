<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;

class ListPermissionsQuery implements Query
{
    public function __construct(
        public readonly ?string $searchTerm = null,
        public readonly ?string $moduleFilter = null,
        public readonly ?string $guardFilter = null,
        public readonly string $sortBy = 'name',
        public readonly string $sortOrder = 'asc',
        public readonly int $perPage = 15
    ) {}
}
