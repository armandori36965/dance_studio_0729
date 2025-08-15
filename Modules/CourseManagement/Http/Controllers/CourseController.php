<?php

namespace Modules\CourseManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Modules\Shared\Presentation\Controllers\BaseController;
use Modules\CourseManagement\Application\Commands\CreateCourseCommand;
use Modules\CourseManagement\Application\Commands\UpdateCourseCommand;
use Modules\CourseManagement\Application\Commands\DeleteCourseCommand;
use Modules\CourseManagement\Application\Commands\ScheduleCourseCommand;
use Modules\CourseManagement\Application\Queries\GetCoursesQuery;
use Modules\CourseManagement\Http\Requests\CreateCourseRequest;
use Modules\CourseManagement\Http\Requests\UpdateCourseRequest;
use Modules\CourseManagement\Http\Requests\ScheduleCourseRequest;
use Modules\CourseManagement\Http\Resources\CourseResource;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;
use Modules\Shared\Infrastructure\Bus\CommandBus;
use Modules\Shared\Infrastructure\Bus\QueryBus;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;

/**
 * 課程控制器
 * 整合 CQRS 架構
 */
class CourseController extends BaseController
{
    public function __construct(
        CommandBus $commandBus,
        QueryBus $queryBus,
        EventBus $eventBus
    ) {
        parent::__construct($commandBus, $queryBus, $eventBus);
    }

    /**
     * 顯示課程列表頁面
     */
    public function index(): View
    {
        return view('coursemanagement::courses.index');
    }

    /**
     * 顯示創建課程表單
     */
    public function create(): View
    {
        return view('coursemanagement::courses.create');
    }

    /**
     * 顯示編輯課程表單
     */
    public function edit(string $id): View
    {
        return view('coursemanagement::courses.edit', compact('id'));
    }

    /**
     * 顯示排課表單
     */
    public function scheduleForm(string $id): View
    {
        return view('coursemanagement::courses.schedule', compact('id'));
    }

    /**
     * 取得課程列表API
     */
    public function apiIndex(Request $request): JsonResponse
    {
        try {
            $query = new GetCoursesQuery(
                status: $request->get('status'),
                level: $request->get('level'),
                teacherId: $request->get('teacher_id'),
                campusId: $request->get('campus_id'),
                perPage: $request->get('per_page', 15)
            );

            $courses = $this->queryBus->handle($query);

            return response()->json([
                'success' => true,
                'data' => $courses,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '獲取課程列表失敗：' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 創建課程
     */
    public function store(CreateCourseRequest $request): JsonResponse
    {
        try {
            $command = new CreateCourseCommand(
                name: $request->input('name'),
                description: $request->input('description'),
                teacherId: new TeacherId($request->input('teacher_id')),
                campusId: new CampusId($request->input('campus_id')),
                maxStudents: $request->input('max_students'),
                price: $request->input('price'),
                durationMinutes: $request->input('duration_minutes'),
                level: $request->input('level')
            );

            $course = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '課程創建成功',
                'data' => $course->toArray()
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '課程創建失敗：' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 取得單一課程
     */
    public function show(string $id): JsonResponse
    {
        try {
            $query = new GetCoursesQuery();
            $courses = $this->queryBus->handle($query);

            $course = collect($courses)->firstWhere('id', $id);

            if (!$course) {
                return response()->json([
                    'success' => false,
                    'message' => '課程未找到'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $course
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '獲取課程詳情失敗：' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 更新課程
     */
    public function update(UpdateCourseRequest $request, string $id): JsonResponse
    {
        try {
            $command = new UpdateCourseCommand(
                courseId: new CourseId($id),
                name: new CourseName($request->input('name')),
                description: $request->input('description'),
                teacherId: new TeacherId($request->input('teacher_id')),
                campusId: new CampusId($request->input('campus_id')),
                maxStudents: $request->input('max_students'),
                price: $request->input('price'),
                durationMinutes: $request->input('duration_minutes'),
                level: $request->input('level')
            );

            $course = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '課程更新成功',
                'data' => $course->toArray()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '課程更新失敗：' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 刪除課程
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $command = new DeleteCourseCommand(
                courseId: new CourseId($id)
            );

            $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '課程刪除成功'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '課程刪除失敗：' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 排課
     */
    public function schedule(ScheduleCourseRequest $request, string $id): JsonResponse
    {
        try {
            $schedule = new Schedule(
                startTime: new \DateTimeImmutable($request->input('start_time')),
                endTime: new \DateTimeImmutable($request->input('end_time')),
                dayOfWeek: $request->input('day_of_week'),
                room: $request->input('room')
            );

            $command = new ScheduleCourseCommand(
                courseId: new CourseId($id),
                schedule: $schedule
            );

            $course = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '課程排課成功',
                'data' => $course->toArray()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '課程排課失敗：' . $e->getMessage()
            ], 500);
        }
    }
}
