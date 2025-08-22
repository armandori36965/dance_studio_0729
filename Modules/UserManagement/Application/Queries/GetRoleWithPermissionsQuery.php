<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

/**
 * 獲取角色及其權限查詢
 */
class GetRoleWithPermissionsQuery implements Query
{
    public function __construct(
        private readonly RoleId $roleId
    ) {}

    public function getRoleId(): RoleId
    {
        return $this->roleId;
    }
}
