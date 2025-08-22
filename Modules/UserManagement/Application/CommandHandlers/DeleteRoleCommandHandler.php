<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\DeleteRoleCommand;
use Spatie\Permission\Models\Role;
use Modules\Shared\Application\EventBus;

/**
 * 刪除角色命令處理器
 */
class DeleteRoleCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(DeleteRoleCommand $command): bool
    {
        $role = Role::find($command->getRoleId()->value());

        if (!$role) {
            throw new \InvalidArgumentException('角色不存在');
        }

        // 檢查是否有用戶使用此角色
        if ($role->users()->count() > 0) {
            throw new \InvalidArgumentException('無法刪除角色：仍有用戶使用此角色');
        }

        $deleted = $role->delete();

        if ($deleted) {
            // 這裡可以分派領域事件
            // $this->eventBus->dispatchAll($role->releaseEvents());
        }

        return $deleted;
    }
}
