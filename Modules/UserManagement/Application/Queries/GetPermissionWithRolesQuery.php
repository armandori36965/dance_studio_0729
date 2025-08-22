<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\UserManagement\Domain\ValueObjects\PermissionId;

/**
 * 獲取權限及其角色查詢
 */
class GetPermissionWithRolesQuery implements Query
{
    public function __construct(
        private readonly PermissionId $permissionId
    ) {}

    public function getPermissionId(): PermissionId
    {
        return $this->permissionId;
    }
}
