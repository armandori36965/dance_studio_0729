<?php

namespace Modules\AttendanceManagement\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Modules\AttendanceManagement\Application\Commands\MarkAttendanceCommand;
use Modules\AttendanceManagement\Application\Queries\GetAttendanceQuery;
use Modules\AttendanceManagement\Application\Queries\ListAttendanceQuery;
use Modules\AttendanceManagement\Http\Requests\MarkAttendanceRequest;
use Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId;
use Modules\AttendanceManagement\Domain\ValueObjects\CourseId;
use Modules\AttendanceManagement\Domain\ValueObjects\StudentId;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * 考勤控制器
 */
class AttendanceController extends BaseController
{
    public function __construct(
        CommandBus $commandBus,
        QueryBus $queryBus,
        EventBus $eventBus,
        PermissionService $permissionService
    ) {
        parent::__construct($commandBus, $queryBus, $eventBus, $permissionService);
    }

    /**
     * 顯示考勤列表
     */
    public function index(Request $request): \Illuminate\View\View
    {
        try {
            $query = new ListAttendanceQuery(
                studentId: $request->get('student_id') ? new \Modules\Shared\Domain\ValueObjects\UserId($request->get('student_id')) : null,
                courseId: $request->get('course_id') ? new \Modules\CourseManagement\Domain\ValueObjects\CourseId($request->get('course_id')) : null,
                startDate: $request->get('date') ? \Carbon\Carbon::parse($request->get('date')) : null,
                endDate: $request->get('date') ? \Carbon\Carbon::parse($request->get('date')) : null,
                status: $request->get('status'),
                page: $request->get('page', 1),
                perPage: $request->get('per_page', 10)
            );

            $result = $this->queryBus->handle($query);

            return view('attendancemanagement::attendance.index', [
                'attendances' => $result['data'],
                'pagination' => [
                    'current_page' => $result['page'],
                    'per_page' => $result['per_page'],
                    'total' => $result['total'],
                    'total_pages' => $result['total_pages']
                ]
            ]);
        } catch (\Modules\Shared\Domain\Exceptions\AuthorizationException $e) {
            abort(403, $e->getMessage());
        } catch (\Exception $e) {
            abort(500, '系統錯誤');
        }
    }

    /**
     * 顯示考勤標記頁面
     */
    public function mark(): \Illuminate\View\View
    {
        return view('attendancemanagement::attendance.mark', [
            'errors' => new \Illuminate\Support\ViewErrorBag()
        ]);
    }

    /**
     * 標記考勤
     */
    public function store(MarkAttendanceRequest $request): JsonResponse
    {
        try {
            $command = new MarkAttendanceCommand(
                new \Modules\Shared\Domain\ValueObjects\UserId($request->student_id),
                new \Modules\CourseManagement\Domain\ValueObjects\CourseId($request->course_id),
                \Carbon\Carbon::parse($request->date),
                $request->status,
                null, // checkInTime
                null, // checkOutTime
                $request->notes,
                \Illuminate\Support\Facades\Auth::user() ? new \Modules\Shared\Domain\ValueObjects\UserId(\Illuminate\Support\Facades\Auth::user()->id) : null
            );

            $attendanceDTO = $this->commandBus->dispatch($command);

            return response()->json([
                'success' => true,
                'message' => '考勤記錄成功',
                'data' => $attendanceDTO
            ]);

        } catch (\Modules\Shared\Domain\Exceptions\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        } catch (\Modules\Shared\Domain\Exceptions\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '系統錯誤'
            ], 500);
        }
    }

    /**
     * 顯示考勤詳情
     */
    public function show(int $id): \Illuminate\View\View
    {
        try {
            $query = new GetAttendanceQuery(new AttendanceId($id));
            $attendance = $this->queryBus->handle($query);

            return view('attendancemanagement::attendance.show', [
                'attendance' => $attendance
            ]);
        } catch (\Modules\AttendanceManagement\Domain\Exceptions\AttendanceNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (\Modules\Shared\Domain\Exceptions\AuthorizationException $e) {
            abort(403, $e->getMessage());
        } catch (\Exception $e) {
            abort(500, '系統錯誤');
        }
    }
}
