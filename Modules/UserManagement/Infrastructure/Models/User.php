<?php

namespace Modules\UserManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Modules\UserManagement\Database\Factories\UserFactory;


/**
 * Eloquent User 模型
 * 整合 JWT 認證和權限系統
 */
class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * 指定 Spatie Permission 的 guard
     */
    protected $guard_name = 'web';

    /**
     * 指定表名
     */
    protected $table = 'users';

    /**
     * 指定 Factory 類別
     */
    protected static function newFactory()
    {
        return new \Modules\UserManagement\Database\Factories\UserFactory();
    }

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'email',
        'password',
        'name',
        'phone',
        'status',
        'role',
        'avatar',
        'email_verified_at',
        'last_login_at',
        'remember_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * 設置用戶狀態
     */
    public function setStatusAttribute($value)
    {
        if ($value instanceof \Modules\Shared\Domain\Enums\UserStatus) {
            $this->attributes['status'] = $value->value;
        } else {
            $this->attributes['status'] = $value;
        }
    }

    /**
     * 設置角色
     */
    public function setRoleAttribute($value)
    {
        $this->attributes['role'] = $value;
    }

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
     * 取得認證識別符名稱
     */
    public function getAuthIdentifierName()
    {
        return $this->getKeyName();
    }

    /**
     * 取得認證識別符
     */
    public function getAuthIdentifier()
    {
        return $this->getAttribute($this->getAuthIdentifierName());
    }

    /**
     * 取得認證密碼
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * 取得記住我 token
     */
    public function getRememberToken()
    {
        return $this->remember_token;
    }

    /**
     * 設置記住我 token
     */
    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    /**
     * 取得記住我 token 名稱
     */
    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    /**
     * 檢查是否有校區存取權限
     */
    public function hasCampusAccess(string $campusId): bool
    {
        // 超級管理員擁有所有校區權限
        if ($this->hasRole('super_admin')) {
            return true;
        }

        // 檢查使用者是否有該校區的權限
        // 這裡可以根據實際需求實作校區權限檢查邏輯
        // 例如：檢查 user_campus_permissions 表
        return true; // 暫時回傳 true，等待實作具體邏輯
    }
}
