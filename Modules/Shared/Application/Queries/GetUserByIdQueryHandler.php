<?php

namespace Modules\Shared\Application\Queries;

use Modules\Shared\Domain\Entities\User;

/**
 * 根據 ID 查詢用戶 Query Handler
 */
class GetUserByIdQueryHandler
{
    public function handle(GetUserByIdQuery $query): ?User
    {
        return User::find($query->userId->value());
    }
}
