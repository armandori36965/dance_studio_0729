<?php

namespace Modules\UserManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * 角色 Eloquent 模型
 */
class Role extends Model
{
    use HasFactory;

    /**
     * 與模型關聯的資料表
     */
    protected $table = 'roles';

    /**
     * 可以批量賦值的屬性
     */
    protected $fillable = [
        'id',
        'name',
        'display_name',
        'description',
        'is_active',
        'permissions',
    ];

    /**
     * 應該被轉換的屬性
     */
    protected $casts = [
        'is_active' => 'boolean',
        'permissions' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * 主鍵設定
     */
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * 與用戶的關聯
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'id');
    }

    /**
     * 檢查是否有指定權限
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }

    /**
     * 添加權限
     */
    public function addPermission(string $permission): void
    {
        $permissions = $this->permissions ?? [];
        if (!in_array($permission, $permissions)) {
            $permissions[] = $permission;
            $this->permissions = $permissions;
            $this->save();
        }
    }

    /**
     * 移除權限
     */
    public function removePermission(string $permission): void
    {
        $permissions = $this->permissions ?? [];
        $key = array_search($permission, $permissions);
        if ($key !== false) {
            unset($permissions[$key]);
            $this->permissions = array_values($permissions);
            $this->save();
        }
    }

    /**
     * 啟用角色
     */
    public function activate(): void
    {
        $this->is_active = true;
        $this->save();
    }

    /**
     * 停用角色
     */
    public function deactivate(): void
    {
        $this->is_active = false;
        $this->save();
    }

    /**
     * 範圍查詢：啟用的角色
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * 範圍查詢：停用的角色
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * 範圍查詢：根據權限篩選
     */
    public function scopeWithPermission($query, string $permission)
    {
        return $query->whereJsonContains('permissions', $permission);
    }
}
