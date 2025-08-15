<?php

namespace Modules\CourseManagement\Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Modules\UserManagement\Infrastructure\Models\User;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;

/**
 * 課程控制器功能測試
 */
class CourseControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 創建測試用戶
        $this->user = User::factory()->create();
        
        // 模擬認證
        $this->actingAs($this->user);
    }

    /**
     * 測試課程列表頁面
     */
    public function test_can_view_course_index_page(): void
    {
        $response = $this->get(route('coursemanagement.courses.index'));

        $response->assertStatus(200);
        $response->assertViewIs('coursemanagement::courses.index');
        $response->assertSee('課程管理');
    }

    /**
     * 測試創建課程頁面
     */
    public function test_can_view_create_course_page(): void
    {
        $response = $this->get(route('coursemanagement.courses.create'));

        $response->assertStatus(200);
        $response->assertViewIs('coursemanagement::courses.create');
        $response->assertSee('新增課程');
    }

    /**
     * 測試編輯課程頁面
     */
    public function test_can_view_edit_course_page(): void
    {
        // 創建測試課程
        $course = $this->createTestCourse();

        $response = $this->get(route('coursemanagement.courses.edit', $course->getId()->toString()));

        $response->assertStatus(200);
        $response->assertViewIs('coursemanagement::courses.edit');
        $response->assertSee('編輯課程');
    }

    /**
     * 測試排課頁面
     */
    public function test_can_view_schedule_course_page(): void
    {
        // 創建測試課程
        $course = $this->createTestCourse();

        $response = $this->get(route('coursemanagement.courses.schedule', $course->getId()->toString()));

        $response->assertStatus(200);
        $response->assertViewIs('coursemanagement::courses.schedule');
        $response->assertSee('課程排課');
    }

    /**
     * 測試創建課程API
     */
    public function test_can_create_course_via_api(): void
    {
        $courseData = [
            'name' => '測試課程',
            'description' => '這是一個測試課程',
            'teacher_id' => 1,
            'campus_id' => 1,
            'max_students' => 20,
            'price' => 1500.00,
            'duration_minutes' => 90,
            'level' => 'beginner'
        ];

        $response = $this->postJson(route('coursemanagement.courses.store'), $courseData);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => '課程創建成功'
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'name',
                'description',
                'teacher_id',
                'campus_id',
                'max_students',
                'price',
                'duration_minutes',
                'level',
                'status'
            ]
        ]);
    }

    /**
     * 測試創建課程驗證失敗
     */
    public function test_cannot_create_course_with_invalid_data(): void
    {
        $invalidData = [
            'name' => '', // 空名稱
            'teacher_id' => 'invalid', // 無效教師ID
            'campus_id' => 'invalid', // 無效校區ID
            'max_students' => 0, // 無效學生數
            'price' => -100, // 負價格
            'duration_minutes' => 10, // 太短時長
            'level' => 'invalid' // 無效等級
        ];

        $response = $this->postJson(route('coursemanagement.courses.store'), $invalidData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'name',
            'teacher_id',
            'campus_id',
            'max_students',
            'price',
            'duration_minutes',
            'level'
        ]);
    }

    /**
     * 測試獲取課程列表API
     */
    public function test_can_get_courses_list_via_api(): void
    {
        // 創建多個測試課程
        $this->createTestCourse();
        $this->createTestCourse();

        $response = $this->getJson(route('coursemanagement.courses.api.index'));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
        $response->assertJsonStructure([
            'success',
            'data'
        ]);
    }

    /**
     * 測試獲取單一課程API
     */
    public function test_can_get_single_course_via_api(): void
    {
        $course = $this->createTestCourse();

        $response = $this->getJson(route('coursemanagement.courses.show', $course->getId()->toString()));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
        $response->assertJsonStructure([
            'success',
            'data'
        ]);
    }

    /**
     * 測試獲取不存在的課程
     */
    public function test_cannot_get_nonexistent_course(): void
    {
        $response = $this->getJson(route('coursemanagement.courses.show', 'non-existent-id'));

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => '課程未找到'
        ]);
    }

    /**
     * 測試更新課程API
     */
    public function test_can_update_course_via_api(): void
    {
        $course = $this->createTestCourse();

        $updateData = [
            'name' => '更新後的課程名稱',
            'description' => '更新後的課程描述',
            'teacher_id' => 2,
            'campus_id' => 2,
            'max_students' => 25,
            'price' => 2000.00,
            'duration_minutes' => 120,
            'level' => 'intermediate'
        ];

        $response = $this->putJson(
            route('coursemanagement.courses.update', $course->getId()->toString()),
            $updateData
        );

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => '課程更新成功'
        ]);
    }

    /**
     * 測試刪除課程API
     */
    public function test_can_delete_course_via_api(): void
    {
        $course = $this->createTestCourse();

        $response = $this->deleteJson(route('coursemanagement.courses.destroy', $course->getId()->toString()));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => '課程刪除成功'
        ]);
    }

    /**
     * 測試排課API
     */
    public function test_can_schedule_course_via_api(): void
    {
        $course = $this->createTestCourse();

        $scheduleData = [
            'start_time' => '14:00',
            'end_time' => '15:30',
            'day_of_week' => 'monday',
            'room' => 'A101'
        ];

        $response = $this->postJson(
            route('coursemanagement.courses.schedule', $course->getId()->toString()),
            $scheduleData
        );

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => '課程排課成功'
        ]);
    }

    /**
     * 測試排課驗證失敗
     */
    public function test_cannot_schedule_course_with_invalid_data(): void
    {
        $course = $this->createTestCourse();

        $invalidScheduleData = [
            'start_time' => '15:30',
            'end_time' => '14:00', // 結束時間早於開始時間
            'day_of_week' => 'invalid_day',
            'room' => '' // 空教室
        ];

        $response = $this->postJson(
            route('coursemanagement.courses.schedule', $course->getId()->toString()),
            $invalidScheduleData
        );

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'end_time',
            'day_of_week',
            'room'
        ]);
    }

    /**
     * 測試課程篩選功能
     */
    public function test_can_filter_courses_by_status(): void
    {
        // 創建不同狀態的課程
        $this->createTestCourse('draft');
        $this->createTestCourse('scheduled');

        $response = $this->getJson(route('coursemanagement.courses.api.index', ['status' => 'draft']));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
    }

    /**
     * 測試課程搜尋功能
     */
    public function test_can_search_courses_by_name(): void
    {
        // 創建測試課程
        $this->createTestCourse();

        $response = $this->getJson(route('coursemanagement.courses.api.index', ['search' => '測試課程']));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
    }

    /**
     * 測試權限檢查
     */
    public function test_unauthorized_user_cannot_access_course_management(): void
    {
        // 登出用戶
        $this->post('/logout');

        $response = $this->get(route('coursemanagement.courses.index'));

        $response->assertRedirect('/login');
    }

    /**
     * 創建測試課程
     */
    private function createTestCourse(string $status = 'draft'): Course
    {
        return Course::create(
            new CourseName('測試課程'),
            '這是一個測試課程',
            new TeacherId(1),
            new CampusId(1),
            20,
            1500.00,
            90,
            'beginner'
        );
    }
}
