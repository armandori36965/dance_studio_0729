<?php

namespace Modules\AttendanceManagement\Infrastructure\Repositories;

use Modules\AttendanceManagement\Domain\Repositories\AttendanceRepositoryInterface;
use Modules\AttendanceManagement\Domain\Entities\Attendance;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Eloquent 出勤儲存庫實作
 */
class EloquentAttendanceRepository implements AttendanceRepositoryInterface
{
    public function findById(AttendanceId $id): ?Attendance
    {
        $model = Attendance::find($id->value());
        return $model ? $model : null;
    }

    public function save(Attendance $attendance): void
    {
        $attendance->save();
    }

    public function delete(Attendance $attendance): void
    {
        $attendance->delete();
    }

    public function findByStudentAndCourse(
        UserId $studentId,
        CourseId $courseId,
        Carbon $date
    ): ?Attendance {
        return Attendance::where('user_id', $studentId->value())
            ->where('course_id', $courseId->value())
            ->where('attendance_date', $date->toDateString())
            ->first();
    }

    public function findPaginated(
        int $page = 1,
        int $perPage = 15,
        array $filters = []
    ): array {
        $query = Attendance::query();

        // 應用過濾條件
        if (isset($filters['student_id'])) {
            $query->where('user_id', $filters['student_id']);
        }

        if (isset($filters['course_id'])) {
            $query->where('course_id', $filters['course_id']);
        }

        if (isset($filters['start_date'])) {
            $query->where('attendance_date', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('attendance_date', '<=', $filters['end_date']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('attendance_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page)
            ->items();
    }

    public function findByCourseAndDate(
        CourseId $courseId,
        Carbon $date
    ): array {
        return Attendance::where('course_id', $courseId->value())
            ->where('attendance_date', $date->toDateString())
            ->orderBy('created_at', 'asc')
            ->get()
            ->toArray();
    }

    public function findByStudent(
        UserId $studentId,
        ?Carbon $startDate = null,
        ?Carbon $endDate = null
    ): array {
        $query = Attendance::where('user_id', $studentId->value());

        if ($startDate) {
            $query->where('attendance_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('attendance_date', '<=', $endDate);
        }

        return $query->orderBy('attendance_date', 'desc')
            ->get()
            ->toArray();
    }

    public function getStatistics(
        ?CourseId $courseId = null,
        ?UserId $studentId = null,
        ?Carbon $startDate = null,
        ?Carbon $endDate = null
    ): array {
        $query = Attendance::query();

        if ($courseId) {
            $query->where('course_id', $courseId->value());
        }

        if ($studentId) {
            $query->where('user_id', $studentId->value());
        }

        if ($startDate) {
            $query->where('attendance_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('attendance_date', '<=', $endDate);
        }

        $total = $query->count();
        $present = $query->where('status', 'present')->count();
        $absent = $query->where('status', 'absent')->count();
        $late = $query->where('status', 'late')->count();
        $excused = $query->where('status', 'excused')->count();

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'excused' => $excused,
            'attendance_rate' => $total > 0 ? ($present / $total) * 100 : 0
        ];
    }

    public function getDetailedData(
        ?CourseId $courseId = null,
        ?UserId $studentId = null,
        ?Carbon $startDate = null,
        ?Carbon $endDate = null,
        string $groupBy = 'course'
    ): array {
        $query = Attendance::with(['student', 'course', 'recorder']);

        if ($courseId) {
            $query->where('course_id', $courseId->value());
        }

        if ($studentId) {
            $query->where('user_id', $studentId->value());
        }

        if ($startDate) {
            $query->where('attendance_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('attendance_date', '<=', $endDate);
        }

        return $query->orderBy('attendance_date', 'desc')
            ->get()
            ->map(function ($attendance) {
                return (object) [
                    'course_name' => $attendance->course->name ?? 'N/A',
                    'student_name' => $attendance->student->name ?? 'N/A',
                    'attendance_date' => $attendance->attendance_date,
                    'status' => $attendance->status,
                    'check_in_time' => $attendance->check_in_time,
                    'check_out_time' => $attendance->check_out_time,
                    'notes' => $attendance->notes,
                    'recorder_name' => $attendance->recorder->name ?? 'N/A'
                ];
            })
            ->toArray();
    }
}
