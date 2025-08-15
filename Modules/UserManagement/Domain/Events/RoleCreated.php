<?php

namespace Modules\UserManagement\Domain\Events;

use Modules\Shared\Domain\Events\DomainEvent;
use Modules\Shared\Domain\ValueObjects\RoleId;

/**
 * 角色創建事件
 */
class RoleCreated extends DomainEvent
{
    public function __construct(
        private readonly RoleId $roleId,
        private readonly string $name,
        private readonly string $displayName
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

    public function displayName(): string
    {
        return $this->displayName;
    }

    public function getEventName(): string
    {
        return 'role.created';
    }
}
