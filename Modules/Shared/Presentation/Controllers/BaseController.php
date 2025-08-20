<?php

namespace Modules\Shared\Presentation\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;

/**
 * 基礎控制器
 * 提供 CQRS 架構的基礎功能
 */
abstract class BaseController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    protected CommandBus $commandBus;
    protected QueryBus $queryBus;
    protected EventBus $eventBus;
    protected PermissionService $permissionService;

    public function __construct(
        CommandBus $commandBus,
        QueryBus $queryBus,
        EventBus $eventBus,
        PermissionService $permissionService
    ) {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
        $this->eventBus = $eventBus;
        $this->permissionService = $permissionService;
    }

    /**
     * 檢查權限
     */
    protected function checkPermission(string $permission): void
    {
        $this->permissionService->checkPermission($permission);
    }

    /**
     * 檢查多個權限
     */
    protected function checkPermissions(array $permissions): void
    {
        foreach ($permissions as $permission) {
            $this->permissionService->checkPermission($permission);
        }
    }

    /**
     * 檢查任一權限
     */
    protected function checkAnyPermission(array $permissions): void
    {
        foreach ($permissions as $permission) {
            if ($this->permissionService->hasPermission($permission)) {
                return;
            }
        }
        throw new \Modules\Shared\Domain\Exceptions\AuthorizationException("需要任一權限: " . implode(', ', $permissions));
    }
}
