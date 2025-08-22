<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetUserStatsQuery;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;

class GetUserStatsQueryHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function handle(GetUserStatsQuery $query): array
    {
        return $this->userRepository->getStatistics();
    }
}
