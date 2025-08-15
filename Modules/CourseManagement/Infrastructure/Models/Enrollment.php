<?php

namespace Modules\CourseManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * 報名 Eloquent 模型
 */
class Enrollment extends Model
{
    use HasUuids;

    /**
     * 資料表名稱
     */
    protected $table = 'enrollments';

    /**
     * 主鍵設定
     */
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * 可批量賦值的屬性
     */
    protected $fillable = [
        'id',
        'course_id',
        'student_id',
        'enrolled_at',
        'status',
    ];

    /**
     * 屬性轉換
     */
    protected $casts = [
        'enrolled_at' => 'datetime',
        'status' => 'string',
    ];

    /**
     * 與課程的關聯
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(\Modules\CourseManagement\Infrastructure\Models\CourseModel::class, 'course_id', 'id');
    }

    /**
     * 與學生的關聯
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'student_id', 'id');
    }

    /**
     * 取得報名狀態顯示名稱
     */
    public function getStatusDisplayNameAttribute(): string
    {
        return match($this->status) {
            'enrolled' => '已報名',
            'cancelled' => '已取消',
            'completed' => '已完成',
            default => '未知狀態'
        };
    }

    /**
     * 檢查是否為有效報名
     */
    public function isActive(): bool
    {
        return $this->status === 'enrolled';
    }

    /**
     * 檢查是否已取消
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * 檢查是否已完成
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
