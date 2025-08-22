<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\UpdatePermissionCommand;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Application\EventBus;

/**
 * 更新權限命令處理器
 */
class UpdatePermissionCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(UpdatePermissionCommand $command): Permission
    {
        $permission = Permission::find($command->getPermissionId()->value());

        if (!$permission) {
            throw new \InvalidArgumentException('權限不存在');
        }

        // 檢查權限名稱是否已被其他權限使用
        $existingPermission = Permission::where('name', $command->getName()->value())
            ->where('id', '!=', $command->getPermissionId()->value())
            ->first();

        if ($existingPermission) {
            throw new \InvalidArgumentException('權限名稱已被其他權限使用');
        }

        // 更新權限
        $permission->update([
            'name' => $command->getName()->value(),
            'display_name' => $command->getDisplayName()->value(),
            'description' => $command->getDescription(),
            'module' => $command->getModule(),
            'guard_name' => $command->getGuardName(),
        ]);

        // 這裡可以分派領域事件
        // $this->eventBus->dispatchAll($permission->releaseEvents());

        return $permission;
    }
}
