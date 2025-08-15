<?php

namespace Modules\UserManagement\Application\DTOs;

use Modules\UserManagement\Domain\Entities\User;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\Shared\Domain\Enums\UserStatus;

/**
 * 用戶資料傳輸物件
 */
class UserDTO
{
    public function __construct(
        public readonly UserId $id,
        public readonly Email $email,
        public readonly string $name,
        public readonly string $phone,
        public readonly UserStatus $status,
        public readonly RoleId $roleId,
        public readonly ?string $avatar,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt,
        public readonly ?\DateTimeImmutable $lastLoginAt,
        public readonly ?\DateTimeImmutable $emailVerifiedAt
    ) {}

    /**
     * 從實體創建 DTO
     */
    public static function fromEntity(User $user): self
    {
        return new self(
            id: $user->getId(),
            email: $user->getEmail(),
            name: $user->getName(),
            phone: $user->getPhone(),
            status: $user->getStatus(),
            roleId: $user->getRoleId(),
            avatar: $user->getAvatar(),
            createdAt: $user->getCreatedAt(),
            updatedAt: $user->getUpdatedAt(),
            lastLoginAt: $user->getLastLoginAt(),
            emailVerifiedAt: $user->getEmailVerifiedAt()
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id->toString(),
            'email' => $this->email->toString(),
            'name' => $this->name,
            'phone' => $this->phone,
            'status' => $this->status->value,
            'role_id' => $this->roleId->toString(),
            'avatar' => $this->avatar,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
            'last_login_at' => $this->lastLoginAt?->format('Y-m-d H:i:s'),
            'email_verified_at' => $this->emailVerifiedAt?->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * 轉換為 JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray());
    }
}
