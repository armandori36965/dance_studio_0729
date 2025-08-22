<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;

/**
 * 獲取模組權限查詢
 */
class GetModulePermissionsQuery implements Query
{
    public function __construct(
        private readonly string $module
    ) {}

    public function getModule(): string
    {
        return $this->module;
    }
}
