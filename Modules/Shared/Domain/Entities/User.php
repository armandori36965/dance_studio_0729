<?php

namespace Modules\Shared\Domain\Entities;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Modules\Shared\Domain\ValueObjects\UserId;
use Spatie\Permission\Traits\HasRoles;

/**
 * User 實體
 * 整合 JWT 認證和權限系統
 */
class User extends Authenticatable implements JWTSubject
{
    use Notifiable, HasRoles, SoftDeletes;

    /**
     * 指定 Spatie Permission 的 guard
     */
    protected $guard_name = 'web';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'status',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * 取得 JWT 識別符
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * 取得 JWT 自定義聲明
     */
    public function getJWTCustomClaims()
    {
        return [
            'user_id' => $this->id,
            'email' => $this->email,
            'roles' => $this->getRoleNames(),
        ];
    }

    /**
     * 取得用戶 ID 值物件
     */
    public function getUserId(): UserId
    {
        return new UserId($this->id);
    }


}
