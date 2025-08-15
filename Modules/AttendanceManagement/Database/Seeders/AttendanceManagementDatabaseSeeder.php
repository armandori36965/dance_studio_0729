<?php

namespace Modules\AttendanceManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\AttendanceManagement\Domain\Entities\Attendance;
use Modules\Shared\Domain\Entities\User;
use Modules\CourseManagement\Domain\Entities\Course;
use Carbon\Carbon;

class AttendanceManagementDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 取得學生、課程和教師
        $student = User::where('role', 'student')->first();
        $course = Course::first();
        $teacher = User::where('role', 'teacher')->first();
        
        if (!$student || !$course || !$teacher) {
            return;
        }
        
        // 建立測試考勤記錄
        $attendances = [
            [
                'user_id' => $student->id,
                'course_id' => $course->id,
                'attendance_date' => Carbon::today(),
                'status' => 'present',
                'check_in_time' => Carbon::now()->subHours(2),
                'check_out_time' => Carbon::now()->subHours(1),
                'notes' => '準時出席',
                'recorded_by' => $teacher->id,
                'created_at' => Carbon::today()
            ],
            [
                'user_id' => $student->id,
                'course_id' => $course->id,
                'attendance_date' => Carbon::yesterday(),
                'status' => 'present',
                'check_in_time' => Carbon::yesterday()->addHours(14),
                'check_out_time' => Carbon::yesterday()->addHours(16),
                'notes' => '準時出席',
                'recorded_by' => $teacher->id,
                'created_at' => Carbon::yesterday()
            ],
            [
                'user_id' => $student->id,
                'course_id' => $course->id,
                'attendance_date' => Carbon::now()->subDays(2),
                'status' => 'absent',
                'check_in_time' => null,
                'check_out_time' => null,
                'notes' => '請假',
                'recorded_by' => $teacher->id,
                'created_at' => Carbon::now()->subDays(2)
            ]
        ];
        
        foreach ($attendances as $attendanceData) {
            Attendance::create($attendanceData);
        }
    }
}
