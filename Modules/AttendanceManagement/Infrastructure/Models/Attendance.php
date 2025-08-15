<?php

namespace Modules\AttendanceManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * 出勤記錄 Eloquent Model
 */
class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'user_id',
        'course_id',
        'attendance_date',
        'check_in_time',
        'check_out_time',
        'status',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * 學生關聯
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'user_id');
    }

    /**
     * 課程關聯
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo('App\Models\Course', 'course_id');
    }

    /**
     * 記錄人員關聯
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'recorded_by');
    }

    /**
     * 取得出勤狀態的中文描述
     */
    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'present' => '出席',
            'absent' => '缺席',
            'late' => '遲到',
            'excused' => '請假',
            default => '未知'
        };
    }

    /**
     * 取得狀態的 CSS 類別
     */
    public function getStatusClassAttribute(): string
    {
        return match($this->status) {
            'present' => 'badge bg-success',
            'absent' => 'badge bg-danger',
            'late' => 'badge bg-warning',
            'excused' => 'badge bg-info',
            default => 'badge bg-secondary'
        };
    }

    /**
     * 檢查是否為出席
     */
    public function isPresent(): bool
    {
        return $this->status === 'present';
    }

    /**
     * 檢查是否為缺席
     */
    public function isAbsent(): bool
    {
        return $this->status === 'absent';
    }

    /**
     * 檢查是否為遲到
     */
    public function isLate(): bool
    {
        return $this->status === 'late';
    }

    /**
     * 檢查是否為請假
     */
    public function isExcused(): bool
    {
        return $this->status === 'excused';
    }
}
