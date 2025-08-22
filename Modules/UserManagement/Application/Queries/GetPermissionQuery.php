<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\UserManagement\Domain\ValueObjects\PermissionId;

/**
 * 獲取單個權限查詢
 */
class GetPermissionQuery implements Query
{
    public function __construct(
        private readonly PermissionId $permissionId
    ) {}

    public function getPermissionId(): PermissionId
    {
        return $this->permissionId;
    }
}
