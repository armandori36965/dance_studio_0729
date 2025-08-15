<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 更新用戶命令
 */
class UpdateUserCommand implements Command
{
    public function __construct(
        public readonly UserId $userId,
        public readonly string $name,
        public readonly string $phone,
        public readonly ?string $avatar = null
    ) {}

    /**
     * 從陣列創建命令
     */
    public static function fromArray(array $data): self
    {
        return new self(
            userId: new UserId((int) $data['user_id']),
            name: $data['name'],
            phone: $data['phone'],
            avatar: $data['avatar'] ?? null
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'user_id' => $this->userId->toString(),
            'name' => $this->name,
            'phone' => $this->phone,
            'avatar' => $this->avatar
        ];
    }
}
