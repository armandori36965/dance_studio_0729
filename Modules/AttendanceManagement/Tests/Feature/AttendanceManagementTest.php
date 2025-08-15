<?php

namespace Modules\AttendanceManagement\Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Carbon\Carbon;

/**
 * 考勤管理功能測試
 */
class AttendanceManagementTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $student;
    protected $course;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 建立測試用戶（使用基本陣列）
        $this->user = (object) [
            'id' => 1,
            'name' => '測試教師',
            'email' => 'teacher@test.com',
        ];

        // 建立測試學生
        $this->student = (object) [
            'id' => 2,
            'name' => '測試學生',
            'email' => 'student@test.com',
        ];

        // 建立測試課程
        $this->course = (object) [
            'id' => 1,
            'name' => '測試課程',
            'description' => '這是一個測試課程',
        ];
    }

    /**
     * 測試出勤記錄列表頁面
     */
    public function test_can_view_attendance_list(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('attendancemanagement.index'));

        $response->assertStatus(200);
        $response->assertViewIs('attendancemanagement::index');
        $response->assertViewHas('attendances');
    }

    /**
     * 測試建立出勤記錄頁面
     */
    public function test_can_view_create_attendance_form(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('attendancemanagement.create'));

        $response->assertStatus(200);
        $response->assertViewIs('attendancemanagement::create');
    }

    /**
     * 測試建立出勤記錄
     */
    public function test_can_create_attendance_record(): void
    {
        $attendanceData = [
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
            'attendance_date' => now()->format('Y-m-d'),
            'status' => 'present',
            'check_in_time' => '09:00:00',
            'check_out_time' => '10:00:00',
            'notes' => '測試出勤記錄'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('attendancemanagement.store'), $attendanceData);

        $response->assertRedirect(route('attendancemanagement.index'));
        $response->assertSessionHas('success', '出勤記錄已成功建立');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'status' => 'present',
            'notes' => '測試出勤記錄'
        ]);
    }

    /**
     * 測試更新出勤記錄
     */
    public function test_can_update_attendance_record(): void
    {
        // 建立測試出勤記錄
        $attendance = \Modules\AttendanceManagement\Infrastructure\Models\Attendance::factory()->create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'status' => 'present',
        ]);

        $updateData = [
            'status' => 'late',
            'check_in_time' => '09:15:00',
            'notes' => '更新後的記錄'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('attendancemanagement.update', $attendance->id), $updateData);

        $response->assertRedirect(route('attendancemanagement.index'));
        $response->assertSessionHas('success', '出勤記錄已成功更新');

        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'status' => 'late',
            'notes' => '更新後的記錄'
        ]);
    }

    /**
     * 測試查看出勤記錄詳情
     */
    public function test_can_view_attendance_details(): void
    {
        $attendance = \Modules\AttendanceManagement\Infrastructure\Models\Attendance::factory()->create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('attendancemanagement.show', $attendance->id));

        $response->assertStatus(200);
        $response->assertViewIs('attendancemanagement::show');
        $response->assertViewHas('attendance');
    }

    /**
     * 測試編輯出勤記錄頁面
     */
    public function test_can_view_edit_attendance_form(): void
    {
        $attendance = \Modules\AttendanceManagement\Infrastructure\Models\Attendance::factory()->create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('attendancemanagement.edit', $attendance->id));

        $response->assertStatus(200);
        $response->assertViewIs('attendancemanagement::edit');
        $response->assertViewHas('attendance');
    }

    /**
     * 測試驗證錯誤處理
     */
    public function test_validates_required_fields(): void
    {
        $response = $this->actingAs($this->user)
            ->post(route('attendancemanagement.store'), []);

        $response->assertSessionHasErrors([
            'student_id',
            'course_id',
            'attendance_date',
            'status'
        ]);
    }

    /**
     * 測試無效的學生 ID
     */
    public function test_validates_student_exists(): void
    {
        $response = $this->actingAs($this->user)
            ->post(route('attendancemanagement.store'), [
                'student_id' => 99999,
                'course_id' => $this->course->id,
                'attendance_date' => now()->format('Y-m-d'),
                'status' => 'present'
            ]);

        $response->assertSessionHasErrors(['student_id']);
    }

    /**
     * 測試無效的課程 ID
     */
    public function test_validates_course_exists(): void
    {
        $response = $this->actingAs($this->user)
            ->post(route('attendancemanagement.store'), [
                'student_id' => $this->student->id,
                'course_id' => 99999,
                'attendance_date' => now()->format('Y-m-d'),
                'status' => 'present'
            ]);

        $response->assertSessionHasErrors(['course_id']);
    }

    /**
     * 測試無效的出勤狀態
     */
    public function test_validates_attendance_status(): void
    {
        $response = $this->actingAs($this->user)
            ->post(route('attendancemanagement.store'), [
                'student_id' => $this->student->id,
                'course_id' => $this->course->id,
                'attendance_date' => now()->format('Y-m-d'),
                'status' => 'invalid_status'
            ]);

        $response->assertSessionHasErrors(['status']);
    }
}
