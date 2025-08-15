<?php

namespace Modules\Shared\Domain\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * Role 實體
 */
class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'permissions',
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    /**
     * 用戶關聯
     */
    public function users()
    {
        return $this->belongsToMany(
            \Modules\Shared\Domain\Entities\User::class,
            'role_user',
            'role_id',
            'user_id'
        );
    }

    /**
     * 權限關聯
     */
    public function permissions()
    {
        return $this->belongsToMany(
            \Modules\Shared\Domain\Entities\Permission::class,
            'permission_role',
            'role_id',
            'permission_id'
        );
    }

    /**
     * 檢查是否有指定權限
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }
}
