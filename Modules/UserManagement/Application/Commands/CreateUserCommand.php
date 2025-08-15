<?php

namespace Modules\UserManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\Password;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

/**
 * 創建用戶命令
 */
class CreateUserCommand implements Command
{
    public function __construct(
        public readonly Email $email,
        public readonly Password $password,
        public readonly string $name,
        public readonly string $phone,
        public readonly RoleId $roleId,
        public readonly ?string $avatar = null
    ) {}

    /**
     * 從陣列創建命令
     */
    public static function fromArray(array $data): self
    {
        return new self(
            email: new Email($data['email']),
            password: Password::fromPlainText($data['password']),
            name: $data['name'],
            phone: $data['phone'],
            roleId: RoleId::fromString($data['role_id']),
            avatar: $data['avatar'] ?? null
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'email' => $this->email->toString(),
            'name' => $this->name,
            'phone' => $this->phone,
            'role_id' => $this->roleId->toString(),
            'avatar' => $this->avatar
        ];
    }
}
