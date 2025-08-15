<?php

namespace Modules\UserManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 用戶刪除事件
 */
class UserDeleted extends DomainEvent
{
    public function __construct(
        private readonly UserId $userId
    ) {
        parent::__construct();
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'user.deleted';
    }

    /**
     * 獲取用戶 ID
     */
    public function getUserId(): UserId
    {
        return $this->userId;
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'event_name' => $this->getEventName(),
            'user_id' => $this->userId->toString(),
            'occurred_on' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
            'version' => $this->getVersion()
        ];
    }
}
