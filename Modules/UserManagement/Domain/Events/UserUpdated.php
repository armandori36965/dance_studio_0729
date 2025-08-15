<?php

namespace Modules\UserManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * 用戶更新事件
 */
class UserUpdated extends DomainEvent
{
    public function __construct(
        private readonly UserId $userId,
        private readonly array $changes
    ) {
        parent::__construct();
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'user.updated';
    }

    /**
     * 獲取用戶 ID
     */
    public function getUserId(): UserId
    {
        return $this->userId;
    }

    /**
     * 獲取變更內容
     */
    public function getChanges(): array
    {
        return $this->changes;
    }

    /**
     * 檢查是否有特定欄位變更
     */
    public function hasFieldChanged(string $field): bool
    {
        return array_key_exists($field, $this->changes);
    }

    /**
     * 獲取特定欄位的變更
     */
    public function getFieldChange(string $field): ?array
    {
        return $this->changes[$field] ?? null;
    }

    /**
     * 獲取變更的欄位列表
     */
    public function getChangedFields(): array
    {
        return array_keys($this->changes);
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'event_name' => $this->getEventName(),
            'user_id' => $this->userId->toString(),
            'changes' => $this->changes,
            'changed_fields' => $this->getChangedFields(),
            'occurred_on' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
            'version' => $this->getVersion()
        ];
    }
}
