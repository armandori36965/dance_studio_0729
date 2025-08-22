<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\BatchDeletePermissionsCommand;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Application\EventBus;

/**
 * 批量刪除權限命令處理器
 */
class BatchDeletePermissionsCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(BatchDeletePermissionsCommand $command): array
    {
        $deletedPermissions = [];
        $failedPermissions = [];
        $deletedCount = 0;

        foreach ($command->getPermissionIds() as $permissionId) {
            try {
                $permission = Permission::find($permissionId);

                if (!$permission) {
                    $failedPermissions[] = [
                        'id' => $permissionId,
                        'reason' => '權限不存在'
                    ];
                    continue;
                }

                // 檢查是否有角色或用戶使用此權限
                if ($permission->roles()->count() > 0 || $permission->users()->count() > 0) {
                    $failedPermissions[] = [
                        'id' => $permissionId,
                        'name' => $permission->name,
                        'reason' => '仍有角色或用戶使用此權限'
                    ];
                    continue;
                }

                $permissionName = $permission->name;
                $deleted = $permission->delete();

                if ($deleted) {
                    $deletedPermissions[] = $permissionName;
                    $deletedCount++;
                } else {
                    $failedPermissions[] = [
                        'id' => $permissionId,
                        'name' => $permissionName,
                        'reason' => '刪除失敗'
                    ];
                }
            } catch (\Exception $e) {
                $failedPermissions[] = [
                    'id' => $permissionId,
                    'reason' => '刪除異常: ' . $e->getMessage()
                ];
            }
        }

        return [
            'deleted_count' => $deletedCount,
            'deleted_permissions' => $deletedPermissions,
            'failed_permissions' => $failedPermissions
        ];
    }
}
