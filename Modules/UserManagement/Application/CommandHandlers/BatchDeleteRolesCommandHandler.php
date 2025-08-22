<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\BatchDeleteRolesCommand;
use Spatie\Permission\Models\Role;
use Modules\Shared\Application\EventBus;

/**
 * 批量刪除角色命令處理器
 */
class BatchDeleteRolesCommandHandler
{
    public function __construct(
        private readonly EventBus $eventBus
    ) {}

    public function handle(BatchDeleteRolesCommand $command): array
    {
        $deletedRoles = [];
        $failedRoles = [];
        $deletedCount = 0;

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

                // 檢查是否有用戶使用此角色
                if ($role->users()->count() > 0) {
                    $failedRoles[] = [
                        'id' => $roleId,
                        'name' => $role->name,
                        'reason' => '仍有用戶使用此角色'
                    ];
                    continue;
                }

                $roleName = $role->name;
                $deleted = $role->delete();

                if ($deleted) {
                    $deletedRoles[] = $roleName;
                    $deletedCount++;
                } else {
                    $failedRoles[] = [
                        'id' => $roleId,
                        'name' => $roleName,
                        'reason' => '刪除失敗'
                    ];
                }
            } catch (\Exception $e) {
                $failedRoles[] = [
                    'id' => $roleId,
                    'reason' => '刪除異常: ' . $e->getMessage()
                ];
            }
        }

        return [
            'deleted_count' => $deletedCount,
            'deleted_roles' => $deletedRoles,
            'failed_roles' => $failedRoles
        ];
    }
}
