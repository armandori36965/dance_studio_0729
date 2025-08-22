<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\CreatePermissionCommand;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Application\EventBus;

/**
 * 創建權限命令處理器
 */
class CreatePermissionCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(CreatePermissionCommand $command): Permission
    {
        // 檢查權限名稱是否已存在
        if (Permission::where('name', $command->getName()->value())->exists()) {
            throw new \InvalidArgumentException('權限名稱已存在');
        }

        // 創建權限
        $permission = Permission::create([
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
