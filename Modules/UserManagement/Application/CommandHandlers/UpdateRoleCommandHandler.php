<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\UpdateRoleCommand;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Application\EventBus;

/**
 * 更新角色命令處理器
 */
class UpdateRoleCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(UpdateRoleCommand $command): Role
    {
        $role = Role::find($command->getRoleId()->value());

        if (!$role) {
            throw new \InvalidArgumentException('角色不存在');
        }

        // 檢查角色名稱是否已被其他角色使用
        $existingRole = Role::where('name', $command->getName()->value())
            ->where('id', '!=', $command->getRoleId()->value())
            ->first();

        if ($existingRole) {
            throw new \InvalidArgumentException('角色名稱已被其他角色使用');
        }

        // 更新角色
        $role->update([
            'name' => $command->getName()->value(),
            'display_name' => $command->getDisplayName()->value(),
            'description' => $command->getDescription(),
        ]);

        // 更新權限
        if (!empty($command->getPermissionIds())) {
            $permissions = Permission::whereIn('id', $command->getPermissionIds())->get();
            $role->syncPermissions($permissions);
        } else {
            $role->syncPermissions([]);
        }

        // 這裡可以分派領域事件
        // $this->eventBus->dispatchAll($role->releaseEvents());

        return $role;
    }
}
