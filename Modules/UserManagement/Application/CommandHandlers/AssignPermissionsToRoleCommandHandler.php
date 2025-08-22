<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\AssignPermissionsToRoleCommand;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Application\EventBus;

/**
 * 分配權限給角色命令處理器
 */
class AssignPermissionsToRoleCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(AssignPermissionsToRoleCommand $command): Role
    {
        $role = Role::find($command->getRoleId()->value());

        if (!$role) {
            throw new \InvalidArgumentException('角色不存在');
        }

        // 獲取權限並分配給角色
        $permissions = Permission::whereIn('id', $command->getPermissionIds())->get();
        $role->syncPermissions($permissions);

        // 這裡可以分派領域事件
        // $this->eventBus->dispatchAll($role->releaseEvents());

        return $role;
    }
}
