<?php

namespace Modules\AttendanceManagement\Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\AttendanceManagement\Infrastructure\Models\Attendance;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;

/**
 * 出勤記錄單元測試
 */
class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 測試出勤狀態文字屬性
     */
    public function test_attendance_status_text_attribute(): void
    {
        $attendance = new Attendance();
        
        $attendance->status = 'present';
        $this->assertEquals('出席', $attendance->status_text);
        
        $attendance->status = 'absent';
        $this->assertEquals('缺席', $attendance->status_text);
        
        $attendance->status = 'late';
        $this->assertEquals('遲到', $attendance->status_text);
        
        $attendance->status = 'excused';
        $this->assertEquals('請假', $attendance->status_text);
    }

    /**
     * 測試出勤狀態 CSS 類別屬性
     */
    public function test_attendance_status_class_attribute(): void
    {
        $attendance = new Attendance();
        
        $attendance->status = 'present';
        $this->assertEquals('badge bg-success', $attendance->status_class);
        
        $attendance->status = 'absent';
        $this->assertEquals('badge bg-danger', $attendance->status_class);
        
        $attendance->status = 'late';
        $this->assertEquals('badge bg-warning', $attendance->status_class);
        
        $attendance->status = 'excused';
        $this->assertEquals('badge bg-info', $attendance->status_class);
    }

    /**
     * 測試出勤狀態檢查方法
     */
    public function test_attendance_status_check_methods(): void
    {
        $attendance = new Attendance();
        
        $attendance->status = 'present';
        $this->assertTrue($attendance->isPresent());
        $this->assertFalse($attendance->isAbsent());
        $this->assertFalse($attendance->isLate());
        $this->assertFalse($attendance->isExcused());
        
        $attendance->status = 'absent';
        $this->assertFalse($attendance->isPresent());
        $this->assertTrue($attendance->isAbsent());
        $this->assertFalse($attendance->isLate());
        $this->assertFalse($attendance->isExcused());
        
        $attendance->status = 'late';
        $this->assertFalse($attendance->isPresent());
        $this->assertFalse($attendance->isAbsent());
        $this->assertTrue($attendance->isLate());
        $this->assertFalse($attendance->isExcused());
        
        $attendance->status = 'excused';
        $this->assertFalse($attendance->isPresent());
        $this->assertFalse($attendance->isAbsent());
        $this->assertFalse($attendance->isLate());
        $this->assertTrue($attendance->isExcused());
    }

    /**
     * 測試出勤記錄的資料庫操作
     */
    public function test_attendance_database_operations(): void
    {
        // 建立測試資料（使用簡單的 ID）
        $attendance = Attendance::create([
            'user_id' => 1,
            'course_id' => 1,
            'attendance_date' => now()->toDateString(),
            'status' => 'present',
            'check_in_time' => '09:00:00',
            'check_out_time' => '10:00:00',
            'notes' => '測試記錄',
            'recorded_by' => 1,
        ]);

        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'user_id' => 1,
            'course_id' => 1,
            'status' => 'present',
            'notes' => '測試記錄',
        ]);

        // 測試更新
        $attendance->update([
            'status' => 'late',
            'notes' => '更新後的記錄'
        ]);

        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'status' => 'late',
            'notes' => '更新後的記錄'
        ]);
    }

    /**
     * 測試出勤記錄的關聯
     */
    public function test_attendance_relationships(): void
    {
        $attendance = Attendance::create([
            'user_id' => 1,
            'course_id' => 1,
            'attendance_date' => now()->toDateString(),
            'status' => 'present',
            'recorded_by' => 1,
        ]);

        // 測試關聯存在（不測試具體內容，因為模型可能不存在）
        $this->assertNotNull($attendance->student);
        $this->assertNotNull($attendance->course);
        $this->assertNotNull($attendance->recorder);
    }
}
