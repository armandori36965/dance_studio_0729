<?php

namespace Modules\UserManagement\Application\Queries;

use Modules\Shared\Application\Query;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 獲取用戶查詢
 */
class GetUserQuery implements Query
{
    public function __construct(
        public readonly UserId $userId
    ) {}

    /**
     * 從陣列創建查詢
     */
    public static function fromArray(array $data): self
    {
        return new self(
            userId: new UserId((int) $data['user_id'])
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'user_id' => $this->userId->toString()
        ];
    }
}
