<?php

namespace Modules\CampusManagement\Application\QueryHandlers;

use Modules\CampusManagement\Application\Queries\ListCampusesQuery;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\CampusManagement\Application\DTOs\CampusDTO;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 列出校區查詢處理器
 */
class ListCampusesQueryHandler
{
    public function __construct(
        private readonly CampusRepositoryInterface $campusRepository,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(ListCampusesQuery $query): array
    {
        // 檢查權限
        $this->permissionService->checkPermission('campusmanagement.view');

        // 根據查詢條件獲取校區列表
        if ($query->includeDeleted) {
            $campuses = $this->campusRepository->findAll();
        } else {
            $campuses = $this->campusRepository->findAllActive();
        }

        // 根據狀態篩選
        if ($query->status) {
            $campuses = array_filter($campuses, function ($campus) use ($query) {
                return $campus->status() === $query->status;
            });
        }

        // 轉換為DTO
        $campusDTOs = array_map(function ($campus) {
            return CampusDTO::fromEntity($campus);
        }, $campuses);

        // 分頁處理
        $offset = ($query->page - 1) * $query->perPage;
        $paginatedCampuses = array_slice($campusDTOs, $offset, $query->perPage);

        return [
            'data' => $paginatedCampuses,
            'total' => count($campusDTOs),
            'page' => $query->page,
            'per_page' => $query->perPage,
            'total_pages' => ceil(count($campusDTOs) / $query->perPage)
        ];
    }
}
