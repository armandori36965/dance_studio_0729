<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\BatchCreatePermissionsCommand;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Application\EventBus;

/**
 * 批量創建權限命令處理器
 */
class BatchCreatePermissionsCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(BatchCreatePermissionsCommand $command): array
    {
        $createdPermissions = [];
        $createdCount = 0;

        foreach ($command->getPermissions() as $permissionData) {
            // 檢查權限是否已存在
            if (!Permission::where('name', $permissionData['name'])->exists()) {
                $permission = Permission::create([
                    'name' => $permissionData['name'],
                    'display_name' => $permissionData['display_name'],
                    'description' => $permissionData['description'] ?? '',
                    'module' => $command->getModule(),
                    'guard_name' => $command->getGuardName(),
                ]);

                $createdPermissions[] = $permission;
                $createdCount++;
            }
        }

        // 這裡可以分派領域事件
        // foreach ($createdPermissions as $permission) {
        //     $this->eventBus->dispatchAll($permission->releaseEvents());
        // }

        return [
            'created_count' => $createdCount,
            'permissions' => $createdPermissions
        ];
    }
}
