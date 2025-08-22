<?php

namespace Modules\UserManagement\Application\DTOs;

use Modules\UserManagement\Domain\Entities\User;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\Shared\Domain\Enums\UserStatus;
use Illuminate\Support\Collection;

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
        public readonly ?\DateTimeImmutable $emailVerifiedAt,
        public readonly ?Collection $roles = null
    ) {}

    /**
     * 從實體創建 DTO
     */
    public static function fromEntity(User $user): self
    {
        // 獲取角色資訊
        $roles = null;
        try {
            $roleModel = \Spatie\Permission\Models\Role::where('name', $user->getRoleId()->toString())->first();
            if ($roleModel) {
                $roles = collect([$roleModel]);
            }
        } catch (\Exception $e) {
            // 如果無法獲取角色，設為空集合
            $roles = collect([]);
        }

        return new self(
            id: $user->id(),
            email: $user->getEmail(),
            name: $user->getName(),
            phone: $user->getPhone(),
            status: $user->getStatus(),
            roleId: $user->getRoleId(),
            avatar: $user->getAvatar(),
            createdAt: $user->getCreatedAt(),
            updatedAt: $user->getUpdatedAt(),
            lastLoginAt: $user->getLastLoginAt(),
            emailVerifiedAt: $user->getEmailVerifiedAt(),
            roles: $roles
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
            'roles' => $this->roles,
        ];
    }

    /**
     * 轉換為 JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray());
    }

    /**
     * 魔術方法：允許像物件屬性一樣訪問陣列鍵
     */
    public function __get(string $name)
    {
        if ($name === 'roles') {
            return $this->roles;
        }

        if ($name === 'created_at') {
            return (object) [
                'format' => fn($format) => $this->createdAt->format($format),
                'toISOString' => fn() => $this->createdAt->format('c')
            ];
        }

        if ($name === 'email_verified_at') {
            return $this->emailVerifiedAt;
        }

        // 將 snake_case 轉換為 camelCase
        $camelCase = lcfirst(str_replace('_', '', ucwords($name, '_')));
        if (property_exists($this, $camelCase)) {
            return $this->$camelCase;
        }

        return null;
    }
}
