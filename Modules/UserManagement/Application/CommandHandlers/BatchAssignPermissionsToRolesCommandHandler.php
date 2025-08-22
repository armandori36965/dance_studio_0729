<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\BatchAssignPermissionsToRolesCommand;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Modules\Shared\Application\EventBus;

/**
 * 批量分配權限給角色命令處理器
 */
class BatchAssignPermissionsToRolesCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(BatchAssignPermissionsToRolesCommand $command): array
    {
        $successRoles = [];
        $failedRoles = [];
        $successCount = 0;

        // 獲取權限
        $permissions = Permission::whereIn('id', $command->getPermissionIds())->get();

        foreach ($command->getRoleIds() as $roleId) {
            try {
                $role = Role::find($roleId);

                if (!$role) {
                    $failedRoles[] = [
                        'id' => $roleId,
                        'reason' => '角色不存在'
                    ];
                    continue;
                }

                // 分配權限給角色
                $role->syncPermissions($permissions);

                $successRoles[] = $role->name;
                $successCount++;
            } catch (\Exception $e) {
                $failedRoles[] = [
                    'id' => $roleId,
                    'name' => $role->name ?? '未知',
                    'reason' => '分配失敗: ' . $e->getMessage()
                ];
            }
        }

        return [
            'success_count' => $successCount,
            'success_roles' => $successRoles,
            'failed_roles' => $failedRoles,
            'permissions_count' => $permissions->count()
        ];
    }
}
