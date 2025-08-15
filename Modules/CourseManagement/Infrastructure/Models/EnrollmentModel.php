<?php

namespace Modules\CourseManagement\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\CourseManagement\Domain\ValueObjects\EnrollmentId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\Shared\Domain\Enums\EnrollmentStatus;

/**
 * 報名 Eloquent 模型
 */
class EnrollmentModel extends Model
{
    protected $table = 'enrollments';

    protected $fillable = [
        'id',
        'course_id',
        'student_id',
        'status',
        'enrolled_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'status' => EnrollmentStatus::class,
    ];

    /**
     * 與課程的關聯
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(CourseModel::class, 'course_id', 'id');
    }

    /**
     * 與學生的關聯
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(\Modules\UserManagement\Infrastructure\Models\User::class, 'student_id', 'id');
    }

    /**
     * 檢查是否為活躍狀態
     */
    public function isActive(): bool
    {
        return $this->status === EnrollmentStatus::ACTIVE;
    }

    /**
     * 檢查是否已取消
     */
    public function isCancelled(): bool
    {
        return $this->status === EnrollmentStatus::CANCELLED;
    }
}
