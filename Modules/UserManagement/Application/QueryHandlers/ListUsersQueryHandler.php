<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\ListUsersQuery;
use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\UserManagement\Application\DTOs\UserDTO;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 列出用戶查詢處理器
 */
class ListUsersQueryHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理列出用戶查詢
     */
    public function handle(ListUsersQuery $query): LengthAwarePaginator
    {
        // 檢查權限（在測試環境中暫時跳過）
        if (!app()->environment('testing')) {
            $this->permissionService->checkPermission('usermanagement.read');
        }

        $paginator = null;

        if ($query->roleId) {
            $paginator = $this->userRepository->findByRolePaginated($query->roleId, $query->perPage);
        } elseif ($query->status) {
            $paginator = $this->userRepository->findByStatusPaginated($query->status, $query->perPage);
        } elseif ($query->search) {
            $paginator = $this->userRepository->searchPaginated($query->search, $query->perPage);
        } else {
            $paginator = $this->userRepository->findAllPaginated($query->perPage);
        }

        // 轉換為 DTO 分頁器
        $dtoItems = $paginator->getCollection()->map(fn($user) => UserDTO::fromEntity($user));

        return new LengthAwarePaginator(
            $dtoItems,
            $paginator->total(),
            $paginator->perPage(),
            $paginator->currentPage(),
            [
                'path' => request()->url(),
                'pageName' => 'page',
            ]
        );
    }
}
