<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\DeletePermissionCommand;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Application\EventBus;

/**
 * 刪除權限命令處理器
 */
class DeletePermissionCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(DeletePermissionCommand $command): bool
    {
        $permission = Permission::find($command->getPermissionId()->value());

        if (!$permission) {
            throw new \InvalidArgumentException('權限不存在');
        }

        // 檢查是否有角色或用戶使用此權限
        if ($permission->roles()->count() > 0 || $permission->users()->count() > 0) {
            throw new \InvalidArgumentException('無法刪除權限：仍有角色或用戶使用此權限');
        }

        $deleted = $permission->delete();

        if ($deleted) {
            // 這裡可以分派領域事件
            // $this->eventBus->dispatchAll($permission->releaseEvents());
        }

        return $deleted;
    }
}
