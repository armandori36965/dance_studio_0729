<?php

namespace Modules\UserManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

/**
 * 用戶創建事件
 */
class UserCreated extends DomainEvent
{
    public function __construct(
        private readonly UserId $userId,
        private readonly Email $email,
        private readonly string $name,
        private readonly RoleId $roleId
    ) {
        parent::__construct();
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'user.created';
    }

    /**
     * 獲取用戶 ID
     */
    public function getUserId(): UserId
    {
        return $this->userId;
    }

    /**
     * 獲取 Email
     */
    public function getEmail(): Email
    {
        return $this->email;
    }

    /**
     * 獲取用戶名稱
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * 獲取角色 ID
     */
    public function getRoleId(): RoleId
    {
        return $this->roleId;
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'event_name' => $this->getEventName(),
            'user_id' => $this->userId->toString(),
            'email' => $this->email->toString(),
            'name' => $this->name,
            'role_id' => $this->roleId->toString(),
            'occurred_on' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
            'version' => $this->getVersion()
        ];
    }
}
