<?php

namespace Modules\CourseManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * 課程Eloquent模型
 */
class CourseModel extends Model
{
    protected $table = 'courses';

    protected $fillable = [
        'id',
        'name',
        'description',
        'teacher_id',
        'campus_id',
        'max_students',
        'price',
        'duration_minutes',
        'level',
        'status',
        'schedule',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'max_students' => 'integer',
        'duration_minutes' => 'integer',
        'schedule' => 'array',
    ];

    /**
     * 教師關聯
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'teacher_id');
    }

    /**
     * 校區關聯
     */
    public function campus(): BelongsTo
    {
        // 暫時簡化，實際應該關聯到校區模型
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'campus_id');
    }

    /**
     * 學生關聯（透過報名表）
     */
    public function students()
    {
        return $this->belongsToMany(
            \Modules\UserManagement\Infrastructure\Models\User::class,
            'enrollments',
            'course_id',
            'student_id'
        )->wherePivot('status', 'active');
    }
}
