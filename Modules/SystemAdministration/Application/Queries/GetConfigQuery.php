<?php

namespace Modules\SystemAdministration\Application\Queries;

/**
 * 獲取配置查詢
 */
class GetConfigQuery
{
    public function __construct(
        public readonly string $key
    ) {}
}


