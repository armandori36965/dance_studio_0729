<?php

namespace Modules\Shared\Domain\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * Permission 實體
 */
class Permission extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'module',
    ];

    /**
     * 用戶關聯
     */
    public function users()
    {
        return $this->belongsToMany(
            \Modules\Shared\Domain\Entities\User::class,
            'permission_user',
            'permission_id',
            'user_id'
        );
    }

    /**
     * 角色關聯
     */
    public function roles()
    {
        return $this->belongsToMany(
            \Modules\Shared\Domain\Entities\Role::class,
            'permission_role',
            'permission_id',
            'role_id'
        );
    }
}
