<?php

namespace Modules\UserManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

/**
 * 角色分配事件
 */
class RoleAssigned extends DomainEvent
{
    public function __construct(
        private readonly UserId $userId,
        private readonly RoleId $oldRoleId,
        private readonly RoleId $newRoleId
    ) {
        parent::__construct();
    }

    /**
     * 獲取事件名稱
     */
    public function getEventName(): string
    {
        return 'role.assigned';
    }

    /**
     * 獲取用戶 ID
     */
    public function getUserId(): UserId
    {
        return $this->userId;
    }

    /**
     * 獲取舊角色 ID
     */
    public function getOldRoleId(): RoleId
    {
        return $this->oldRoleId;
    }

    /**
     * 獲取新角色 ID
     */
    public function getNewRoleId(): RoleId
    {
        return $this->newRoleId;
    }

    /**
     * 檢查是否為角色升級
     */
    public function isRoleUpgrade(): bool
    {
        $roleHierarchy = [
            'guest' => 1,
            'student' => 2,
            'teacher' => 3,
            'admin' => 4,
            'super_admin' => 5
        ];

        $oldLevel = $roleHierarchy[$this->oldRoleId->getValue()] ?? 0;
        $newLevel = $roleHierarchy[$this->newRoleId->getValue()] ?? 0;

        return $newLevel > $oldLevel;
    }

    /**
     * 檢查是否為角色降級
     */
    public function isRoleDowngrade(): bool
    {
        $roleHierarchy = [
            'guest' => 1,
            'student' => 2,
            'teacher' => 3,
            'admin' => 4,
            'super_admin' => 5
        ];

        $oldLevel = $roleHierarchy[$this->oldRoleId->getValue()] ?? 0;
        $newLevel = $roleHierarchy[$this->newRoleId->getValue()] ?? 0;

        return $newLevel < $oldLevel;
    }

    /**
     * 檢查是否為權限變更
     */
    public function isPrivilegeChange(): bool
    {
        return $this->oldRoleId->hasAdminPrivileges() !== $this->newRoleId->hasAdminPrivileges() ||
               $this->oldRoleId->hasTeacherPrivileges() !== $this->newRoleId->hasTeacherPrivileges();
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'event_name' => $this->getEventName(),
            'user_id' => $this->userId->toString(),
            'old_role_id' => $this->oldRoleId->toString(),
            'new_role_id' => $this->newRoleId->toString(),
            'old_role_name' => $this->oldRoleId->getDisplayName(),
            'new_role_name' => $this->newRoleId->getDisplayName(),
            'is_role_upgrade' => $this->isRoleUpgrade(),
            'is_role_downgrade' => $this->isRoleDowngrade(),
            'is_privilege_change' => $this->isPrivilegeChange(),
            'occurred_on' => $this->getOccurredOn()->format('Y-m-d H:i:s'),
            'version' => $this->getVersion()
        ];
    }
}
