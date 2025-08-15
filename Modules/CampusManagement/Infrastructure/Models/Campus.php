<?php

namespace Modules\CampusManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * 校區Eloquent模型
 */
class Campus extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'campuses';

    protected $fillable = [
        'id',
        'name',
        'address',
        'phone',
        'email',
        'description',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * 課程關聯（暫時註釋，等待CourseManagement模組完成）
     */
    /*
    public function courses()
    {
        return $this->hasMany(\Modules\CourseManagement\Infrastructure\Models\Course::class, 'campus_id');
    }
    */

    /**
     * 用戶關聯（校區管理員）
     */
    public function users()
    {
        return $this->belongsToMany(
            \Modules\UserManagement\Infrastructure\Models\User::class,
            'campus_user',
            'campus_id',
            'user_id'
        );
    }

    /**
     * 檢查是否為活躍狀態
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * 檢查是否已被刪除
     */
    public function isDeleted(): bool
    {
        return $this->status === 'deleted';
    }

    /**
     * 指定 Factory 類別
     */
    protected static function newFactory()
    {
        return new \Modules\CampusManagement\Database\Factories\CampusFactory();
    }
}
