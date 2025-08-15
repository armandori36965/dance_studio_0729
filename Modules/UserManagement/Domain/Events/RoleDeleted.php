<?php

namespace Modules\UserManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Domain\ValueObjects\RoleId;

/**
 * 角色刪除事件
 */
class RoleDeleted extends DomainEvent
{
    public function __construct(
        private readonly RoleId $roleId,
        private readonly string $name
    ) {
        parent::__construct();
    }

    public function roleId(): RoleId
    {
        return $this->roleId;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function getEventName(): string
    {
        return 'role.deleted';
    }
}
