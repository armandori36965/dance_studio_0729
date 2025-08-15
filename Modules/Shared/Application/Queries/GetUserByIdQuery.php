<?php

namespace Modules\Shared\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 根據 ID 查詢用戶 Query
 */
class GetUserByIdQuery implements Query
{
    public function __construct(
        public readonly UserId $userId
    ) {}
}
