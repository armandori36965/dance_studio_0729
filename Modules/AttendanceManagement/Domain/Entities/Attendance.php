<?php

namespace Modules\AttendanceManagement\Domain\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Shared\Domain\ValueObjects\UserId;

/**
 * Attendance 實體
 */
class Attendance extends Model
{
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
    ];

    /**
     * 學生關聯
     */
    public function student()
    {
        return $this->belongsTo(\Modules\Shared\Domain\Entities\User::class, 'user_id');
    }

    /**
     * 課程關聯
     */
    public function course()
    {
        return $this->belongsTo(\Modules\CourseManagement\Domain\Entities\Course::class);
    }

    /**
     * 記錄人員關聯
     */
    public function recorder()
    {
        return $this->belongsTo(\Modules\Shared\Domain\Entities\User::class, 'recorded_by');
    }

    /**
     * 取得學生 ID 值物件
     */
    public function getUserId(): UserId
    {
        return new UserId($this->user_id);
    }
}
