<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\CreateRoleCommand;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Application\EventBus;

/**
 * 創建角色命令處理器
 */
class CreateRoleCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(CreateRoleCommand $command): Role
    {
        // 檢查角色名稱是否已存在
        if (Role::where('name', $command->getName()->value())->exists()) {
            throw new \InvalidArgumentException('角色名稱已存在');
        }

        // 創建角色
        $role = Role::create([
            'name' => $command->getName()->value(),
            'display_name' => $command->getDisplayName()->value(),
            'description' => $command->getDescription(),
        ]);

        // 分配權限
        if (!empty($command->getPermissionIds())) {
            $permissions = Permission::whereIn('id', $command->getPermissionIds())->get();
            $role->syncPermissions($permissions);
        }

        // 這裡可以分派領域事件
        // $this->eventBus->dispatchAll($role->releaseEvents());

        return $role;
    }
}
