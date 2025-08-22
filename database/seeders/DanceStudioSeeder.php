<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DanceStudioSeeder extends Seeder
{
    /**
     * 執行資料填充
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedCampuses();
        $this->seedCourses();
        $this->seedCourseSchedules();
        $this->seedEnrollments();
        $this->seedAttendance();
        $this->seedPayments();
    }

    /**
     * 填充用戶資料
     */
    private function seedUsers(): void
    {
        $users = [
            [
                'name' => '系統管理員',
                'email' => 'admin@dancestudio.com',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'status' => 'active',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '張老師',
                'email' => 'teacher.zhang@dancestudio.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'status' => 'active',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '李老師',
                'email' => 'teacher.li@dancestudio.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'status' => 'active',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '王小明',
                'email' => 'student.wang@dancestudio.com',
                'password' => Hash::make('password'),
                'role' => 'student',
                'status' => 'active',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '李小華',
                'email' => 'student.li@dancestudio.com',
                'password' => Hash::make('password'),
                'role' => 'student',
                'status' => 'active',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert($user);
        }
    }

    /**
     * 填充校區資料
     */
    private function seedCampuses(): void
    {
        $campuses = [
            [
                'name' => '台北總校區',
                'address' => '台北市信義區信義路五段7號',
                'phone' => '02-2345-6789',
                'email' => 'taipei@dancestudio.com',
                'status' => 'active',
                'description' => '位於信義區的精華地段，交通便利',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '新北分校',
                'address' => '新北市板橋區文化路一段100號',
                'phone' => '02-3456-7890',
                'email' => 'banqiao@dancestudio.com',
                'status' => 'active',
                'description' => '板橋區文化中心附近，環境優雅',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '桃園分校',
                'address' => '桃園市桃園區中正路200號',
                'phone' => '03-4567-8901',
                'email' => 'taoyuan@dancestudio.com',
                'status' => 'active',
                'description' => '桃園市中心，設備完善',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($campuses as $campus) {
            DB::table('campuses')->insert($campus);
        }
    }

    /**
     * 填充課程資料
     */
    private function seedCourses(): void
    {
        $courses = [
            [
                'name' => '芭蕾基礎班',
                'description' => '適合初學者的芭蕾基礎課程，培養優雅氣質',
                'level' => 'beginner',
                'duration' => 90,
                'price' => 1200.00,
                'status' => 'active',
                'campus_id' => 1,
                'teacher_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '現代舞進階班',
                'description' => '現代舞技巧提升課程，適合有基礎的學員',
                'level' => 'intermediate',
                'duration' => 120,
                'price' => 1500.00,
                'status' => 'active',
                'campus_id' => 1,
                'teacher_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '街舞基礎班',
                'description' => '街舞入門課程，學習基本舞步和節奏感',
                'level' => 'beginner',
                'duration' => 90,
                'price' => 1000.00,
                'status' => 'active',
                'campus_id' => 2,
                'teacher_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '爵士舞進階班',
                'description' => '爵士舞技巧提升，適合有基礎的學員',
                'level' => 'advanced',
                'duration' => 120,
                'price' => 1800.00,
                'status' => 'active',
                'campus_id' => 2,
                'teacher_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($courses as $course) {
            DB::table('courses')->insert($course);
        }
    }

    /**
     * 填充課程排程資料
     */
    private function seedCourseSchedules(): void
    {
        $schedules = [
            [
                'course_id' => 1,
                'campus_id' => 1,
                'teacher_id' => 2,
                'day_of_week' => 'monday',
                'start_time' => '18:00:00',
                'end_time' => '19:30:00',
                'start_date' => '2025-01-01',
                'end_date' => '2025-12-31',
                'max_students' => 15,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => 1,
                'campus_id' => 1,
                'teacher_id' => 2,
                'day_of_week' => 'wednesday',
                'start_time' => '18:00:00',
                'end_time' => '19:30:00',
                'start_date' => '2025-01-01',
                'end_date' => '2025-12-31',
                'max_students' => 15,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => 2,
                'campus_id' => 1,
                'teacher_id' => 3,
                'day_of_week' => 'tuesday',
                'start_time' => '19:00:00',
                'end_time' => '21:00:00',
                'start_date' => '2025-01-01',
                'end_date' => '2025-12-31',
                'max_students' => 12,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => 3,
                'campus_id' => 2,
                'teacher_id' => 2,
                'day_of_week' => 'friday',
                'start_time' => '19:00:00',
                'end_time' => '20:30:00',
                'start_date' => '2025-01-01',
                'end_date' => '2025-12-31',
                'max_students' => 20,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($schedules as $schedule) {
            DB::table('course_schedules')->insert($schedule);
        }
    }

    /**
     * 填充報名資料
     */
    private function seedEnrollments(): void
    {
        $enrollments = [
            [
                'student_id' => 4,
                'course_id' => 1,
                'schedule_id' => 1,
                'status' => 'active',
                'enrollment_date' => '2025-01-15',
                'start_date' => '2025-01-20',
                'end_date' => '2025-06-20',
                'paid_amount' => 1200.00,
                'total_amount' => 1200.00,
                'notes' => '月費制',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 5,
                'course_id' => 1,
                'schedule_id' => 1,
                'status' => 'active',
                'enrollment_date' => '2025-01-16',
                'start_date' => '2025-01-20',
                'end_date' => '2025-06-20',
                'paid_amount' => 1200.00,
                'total_amount' => 1200.00,
                'notes' => '月費制',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 4,
                'course_id' => 2,
                'schedule_id' => 3,
                'status' => 'active',
                'enrollment_date' => '2025-01-17',
                'start_date' => '2025-01-21',
                'end_date' => '2025-06-21',
                'paid_amount' => 1500.00,
                'total_amount' => 1500.00,
                'notes' => '月費制',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($enrollments as $enrollment) {
            DB::table('enrollments')->insert($enrollment);
        }
    }

    /**
     * 填充出勤資料
     */
    private function seedAttendance(): void
    {
        $attendance = [
            [
                'student_id' => 4,
                'course_id' => 1,
                'schedule_id' => 1,
                'attendance_date' => '2025-01-20',
                'status' => 'present',
                'check_in_time' => '17:55:00',
                'check_out_time' => '19:30:00',
                'recorded_by' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 5,
                'course_id' => 1,
                'schedule_id' => 1,
                'attendance_date' => '2025-01-20',
                'status' => 'present',
                'check_in_time' => '18:00:00',
                'check_out_time' => '19:30:00',
                'recorded_by' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 4,
                'course_id' => 1,
                'schedule_id' => 2,
                'attendance_date' => '2025-01-22',
                'status' => 'present',
                'check_in_time' => '17:58:00',
                'check_out_time' => '19:30:00',
                'recorded_by' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 5,
                'course_id' => 1,
                'schedule_id' => 2,
                'attendance_date' => '2025-01-22',
                'status' => 'absent',
                'recorded_by' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($attendance as $record) {
            DB::table('attendance')->insert($record);
        }
    }

    /**
     * 填充付款資料
     */
    private function seedPayments(): void
    {
        $payments = [
            [
                'student_id' => 4,
                'enrollment_id' => 1,
                'payment_number' => 'PAY-2025-001',
                'amount' => 1200.00,
                'payment_method' => 'cash',
                'status' => 'completed',
                'payment_date' => '2025-01-15',
                'description' => '芭蕾基礎班月費',
                'recorded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 5,
                'enrollment_id' => 2,
                'payment_number' => 'PAY-2025-002',
                'amount' => 1200.00,
                'payment_method' => 'credit_card',
                'status' => 'completed',
                'payment_date' => '2025-01-16',
                'description' => '芭蕾基礎班月費',
                'recorded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 4,
                'enrollment_id' => 3,
                'payment_number' => 'PAY-2025-003',
                'amount' => 1500.00,
                'payment_method' => 'bank_transfer',
                'status' => 'completed',
                'payment_date' => '2025-01-17',
                'description' => '現代舞進階班月費',
                'recorded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($payments as $payment) {
            DB::table('payments')->insert($payment);
        }
    }
}

