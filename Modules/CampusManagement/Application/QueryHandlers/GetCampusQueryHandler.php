<?php

namespace Modules\CampusManagement\Application\QueryHandlers;

use Modules\CampusManagement\Application\Queries\GetCampusQuery;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\CampusManagement\Application\DTOs\CampusDTO;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\CampusManagement\Domain\Exceptions\CampusNotFoundException;

/**
 * 獲取校區查詢處理器
 */
class GetCampusQueryHandler
{
    public function __construct(
        private readonly CampusRepositoryInterface $campusRepository,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(GetCampusQuery $query): CampusDTO
    {
        // 檢查權限
        $this->permissionService->checkPermission('campusmanagement.view');

        // 查找校區
        $campus = $this->campusRepository->findById($query->campusId);
        if (!$campus) {
            throw new CampusNotFoundException($query->campusId);
        }

        return CampusDTO::fromEntity($campus);
    }
}
