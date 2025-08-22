<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;

class SearchUsersQuery implements Query
{
    public function __construct(
        public readonly ?string $searchTerm = null,
        public readonly ?string $status = null,
        public readonly ?string $role = null,
        public readonly ?string $dateFilter = null,
        public readonly ?string $emailVerified = null,
        public readonly string $sortBy = 'created_at',
        public readonly string $sortOrder = 'desc',
        public readonly int $perPage = 15
    ) {}
}
