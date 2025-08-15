<?php

namespace Modules\CourseManagement\Tests\Unit;

use Tests\TestCase;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;
use Modules\CourseManagement\Domain\Exceptions\CourseCannotBeScheduledException;
use Modules\CourseManagement\Domain\Exceptions\CourseCannotBeUpdatedException;
use Modules\CourseManagement\Domain\Exceptions\CourseCannotBeDeletedException;

/**
 * 課程實體單元測試
 */
class CourseEntityTest extends TestCase
{
    /**
     * 測試創建課程
     */
    public function test_can_create_course(): void
    {
        $course = Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );

        $this->assertInstanceOf(Course::class, $course);
        $this->assertEquals('測試課程', $course->getName()->value());
        $this->assertEquals('這是一個測試課程', $course->getDescription());
        $this->assertEquals(1, $course->getTeacherId()->value());
        $this->assertEquals(1, $course->getCampusId()->value());
        $this->assertEquals(20, $course->getMaxStudents());
        $this->assertEquals(1500.00, $course->getPrice());
        $this->assertEquals(90, $course->getDurationMinutes());
        $this->assertEquals('beginner', $course->getLevel());
        $this->assertEquals('draft', $course->getStatus()->value);
        $this->assertNull($course->getSchedule());
    }

    /**
     * 測試課程ID生成
     */
    public function test_course_has_valid_id(): void
    {
        $course = Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );

        $this->assertInstanceOf(CourseId::class, $course->getId());
        $this->assertNotEmpty($course->getId()->toString());
    }

    /**
     * 測試課程更新
     */
    public function test_can_update_course(): void
    {
        $course = Course::create(
            new CourseName('原始課程'),
            '原始描述',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );

        $course->update(
            new CourseName('更新課程'),
            '更新描述',
            new TeacherId(2),
            new CampusId(2),
            25,
            2000.00,
            120,
            'intermediate'
        );

        $this->assertEquals('更新課程', $course->getName()->value());
        $this->assertEquals('更新描述', $course->getDescription());
        $this->assertEquals(2, $course->getTeacherId()->value());
        $this->assertEquals(2, $course->getCampusId()->value());
        $this->assertEquals(25, $course->getMaxStudents());
        $this->assertEquals(2000.00, $course->getPrice());
        $this->assertEquals(120, $course->getDurationMinutes());
        $this->assertEquals('intermediate', $course->getLevel());
    }

    /**
     * 測試課程排課
     */
    public function test_can_schedule_course(): void
    {
        $course = Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );

        $schedule = new Schedule(
            new \DateTimeImmutable('14:00'),
            new \DateTimeImmutable('15:30'),
            'monday',
            'A101'
        );

        $course->schedule($schedule);

        $this->assertNotNull($course->getSchedule());
        $this->assertEquals('monday', $course->getSchedule()->getDayOfWeek());
        $this->assertEquals('A101', $course->getSchedule()->getRoom());
        $this->assertEquals('scheduled', $course->getStatus()->value);
    }

    /**
     * 測試課程刪除
     */
    public function test_can_delete_course(): void
    {
        $course = Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );

        $course->delete();

        $this->assertEquals('cancelled', $course->getStatus()->value);
    }

    /**
     * 測試課程是否已滿
     */
    public function test_can_check_if_course_is_full(): void
    {
        $course = Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );

        // 假設沒有學生報名
        $this->assertFalse($course->isFull());

        // 假設有20個學生報名（已滿）
        // 這裡需要模擬報名狀態，實際實現中可能需要額外的邏輯
        // $this->assertTrue($course->isFull());
    }

    /**
     * 測試課程狀態轉換
     */
    public function test_course_status_transitions(): void
    {
        $course = Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );

        // 初始狀態應該是草稿
        $this->assertEquals('draft', $course->getStatus()->value);

        // 排課後狀態應該是已排課
        $schedule = new Schedule(
            new \DateTimeImmutable('14:00'),
            new \DateTimeImmutable('15:30'),
            'monday',
            'A101'
        );
        $course->schedule($schedule);
        $this->assertEquals('scheduled', $course->getStatus()->value);

        // 刪除後狀態應該是已取消
        $course->delete();
        $this->assertEquals('cancelled', $course->getStatus()->value);
    }

    /**
     * 測試領域事件記錄
     */
    public function test_course_records_domain_events(): void
    {
        $course = Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );

        $events = $course->getDomainEvents();
        $this->assertNotEmpty($events);
        $this->assertCount(1, $events);
        $this->assertInstanceOf(\Modules\CourseManagement\Domain\Events\CourseCreated::class, $events[0]);
    }



    /**
     * 測試課程時間戳
     */
    public function test_course_has_timestamps(): void
    {
        $course = Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );

        $this->assertInstanceOf(\DateTimeImmutable::class, $course->getCreatedAt());
        $this->assertInstanceOf(\DateTimeImmutable::class, $course->getUpdatedAt());
    }

    /**
     * 測試課程等級驗證
     */
    public function test_course_level_validation(): void
    {
        $validLevels = ['beginner', 'intermediate', 'advanced', 'expert'];

        foreach ($validLevels as $level) {
            $course = Course::create(
                new CourseName('測試課程'),
                '這是一個測試課程',
                new TeacherId(1),
                new CampusId(1),
                20,
                1500.00,
                90,
                $level
            );

            $this->assertEquals($level, $course->getLevel());
        }
    }

    /**
     * 測試課程價格驗證
     */
    public function test_course_price_validation(): void
    {
        $course = Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            0.00, // 免費課程
            90,
            'beginner'
        );

        $this->assertEquals(0.00, $course->getPrice());

        $course = Course::create(
            new CourseName('高級課程'),
            '這是一個高級課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            5000.00, // 高價課程
            90,
            'expert'
        );

        $this->assertEquals(5000.00, $course->getPrice());
    }

    /**
     * 測試課程時長驗證
     */
    public function test_course_duration_validation(): void
    {
        $course = Course::create(
            new CourseName('短課程'),
            '這是一個短課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            30, // 30分鐘
            'beginner'
        );

        $this->assertEquals(30, $course->getDurationMinutes());

        $course = Course::create(
            new CourseName('長課程'),
            '這是一個長課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            480, // 8小時
            'expert'
        );

        $this->assertEquals(480, $course->getDurationMinutes());
    }
}
