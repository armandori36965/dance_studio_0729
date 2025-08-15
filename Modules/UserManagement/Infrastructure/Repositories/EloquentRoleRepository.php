<?php

namespace Modules\UserManagement\Infrastructure\Repositories;

use Modules\UserManagement\Domain\Repositories\RoleRepositoryInterface;
use Modules\UserManagement\Domain\Entities\Role;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Spatie\Permission\Models\Role as RoleModel;
use Illuminate\Support\Collection;

/**
 * 角色倉儲的 Eloquent 實作
 */
class EloquentRoleRepository implements RoleRepositoryInterface
{
    public function findById(RoleId $roleId): ?Role
    {
        $model = RoleModel::where('name', $roleId->toString())->first();
        
        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    public function findByName(string $name): ?Role
    {
        $model = RoleModel::where('name', $name)->first();
        
        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    public function findAll(): array
    {
        return RoleModel::all()
            ->map(fn($model) => $this->toEntity($model))
            ->toArray();
    }

    public function findActive(): array
    {
        return RoleModel::all()
            ->map(fn($model) => $this->toEntity($model))
            ->toArray();
    }

    public function save(Role $role): void
    {
        $data = [
            'id' => $role->id()->toString(),
            'name' => $role->name(),
            'display_name' => $role->displayName(),
            'description' => $role->description(),
            'is_active' => $role->isActive(),
            'permissions' => json_encode($role->permissions()),
            'created_at' => $role->createdAt(),
            'updated_at' => $role->updatedAt(),
        ];

        RoleModel::updateOrCreate(
            ['id' => $role->id()->toString()],
            $data
        );
    }

    public function delete(RoleId $roleId): void
    {
        RoleModel::where('name', $roleId->toString())->delete();
    }

    public function exists(RoleId $roleId): bool
    {
        return RoleModel::where('name', $roleId->toString())->exists();
    }

    public function nameExists(string $name): bool
    {
        return RoleModel::where('name', $name)->exists();
    }

    public function findByPermission(string $permission): array
    {
        return RoleModel::whereHas('permissions', function($query) use ($permission) {
            $query->where('name', $permission);
        })->get()
        ->map(fn($model) => $this->toEntity($model))
        ->toArray();
    }

    /**
     * 將 Eloquent 模型轉換為領域實體
     */
    private function toEntity(RoleModel $model): Role
    {
        return Role::reconstruct(
            id: new \Modules\Shared\Domain\ValueObjects\RoleId($model->name),
            name: $model->name,
            displayName: $model->name,
            description: $model->name,
            isActive: true,
            permissions: $model->permissions->pluck('name')->toArray(),
            createdAt: $model->created_at ? \DateTimeImmutable::createFromInterface($model->created_at) : new \DateTimeImmutable(),
            updatedAt: $model->updated_at ? \DateTimeImmutable::createFromInterface($model->updated_at) : new \DateTimeImmutable()
        );
    }
}
