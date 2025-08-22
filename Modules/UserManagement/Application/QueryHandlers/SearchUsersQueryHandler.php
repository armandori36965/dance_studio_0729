<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\SearchUsersQuery;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\UserManagement\Application\DTOs\UserDTO;

class SearchUsersQueryHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function handle(SearchUsersQuery $query): array
    {
        // 構建搜尋條件
        $searchConditions = [];

        if ($query->searchTerm) {
            $searchConditions['search'] = $query->searchTerm;
        }

        if ($query->status) {
            $searchConditions['status'] = $query->status;
        }

        if ($query->role) {
            $searchConditions['role'] = $query->role;
        }

        if ($query->dateFilter) {
            $searchConditions['date_filter'] = $query->dateFilter;
        }

        if ($query->emailVerified) {
            $searchConditions['email_verified'] = $query->emailVerified;
        }

        // 執行搜尋（簡化版本，使用現有的 search 方法）
        $searchKeyword = $query->searchTerm ?? '';
        $users = $this->userRepository->search($searchKeyword, $query->perPage);

        // 轉換為 DTO
        return array_map(fn($user) => UserDTO::fromEntity($user), $users);
    }
}
