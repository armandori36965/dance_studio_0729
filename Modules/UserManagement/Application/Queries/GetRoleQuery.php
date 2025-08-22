<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

/**
 * 獲取單個角色查詢
 */
class GetRoleQuery implements Query
{
    public function __construct(
        private readonly RoleId $roleId
    ) {}

    public function getRoleId(): RoleId
    {
        return $this->roleId;
    }
}
