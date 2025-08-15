<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 刪除用戶命令
 */
class DeleteUserCommand implements Command
{
    public function __construct(
        public readonly UserId $userId,
        public readonly bool $permanent = false
    ) {}

    /**
     * 從陣列創建命令
     */
    public static function fromArray(array $data): self
    {
        return new self(
            userId: new UserId($data['user_id']),
            permanent: $data['permanent'] ?? false
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'user_id' => $this->userId->toString(),
            'permanent' => $this->permanent
        ];
    }
}
