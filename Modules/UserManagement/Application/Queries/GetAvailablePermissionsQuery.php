<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;

/**
 * 獲取可用權限列表查詢
 */
class GetAvailablePermissionsQuery implements Query
{
    public function __construct(
        private readonly ?string $module = null
    ) {}

    public function getModule(): ?string
    {
        return $this->module;
    }
}
