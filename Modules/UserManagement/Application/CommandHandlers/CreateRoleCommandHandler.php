<?php

namespace Modules\UserManagement\Application\CommandHandlers;

use Modules\UserManagement\Application\Commands\CreateRoleCommand;
use Modules\UserManagement\Domain\Entities\Role;
use Modules\UserManagement\Domain\Repositories\RoleRepositoryInterface;
use Modules\UserManagement\Application\DTOs\RoleDTO;
use Modules\Shared\Application\EventBus;

class CreateRoleCommandHandler
{
    public function __construct(
        private readonly RoleRepositoryInterface $roleRepository,
        private readonly EventBus $eventBus
    ) {}

    public function handle(CreateRoleCommand $command): RoleDTO
    {
        // 創建角色實體
        $role = Role::create(
            $command->name,
            $command->displayName,
            $command->description,
            $command->permissions
        );

        // 保存角色
        $this->roleRepository->save($role);

        // 發送領域事件
        $this->eventBus->dispatchAll($role->recordedEvents());

        // 返回 DTO
        return RoleDTO::fromEntity($role);
    }
}
