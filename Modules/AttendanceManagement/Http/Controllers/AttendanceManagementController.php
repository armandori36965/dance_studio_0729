<?php

namespace Modules\AttendanceManagement\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Modules\AttendanceManagement\Http\Requests\MarkAttendanceRequest;
use Modules\AttendanceManagement\Http\Requests\UpdateAttendanceRequest;
use Modules\AttendanceManagement\Http\Requests\BatchMarkAttendanceRequest;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;

class AttendanceManagementController extends BaseController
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
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = new \Modules\AttendanceManagement\Application\Queries\ListAttendanceQuery(
            studentId: $request->get('student_id') ? new \Modules\Shared\Domain\ValueObjects\UserId($request->get('student_id')) : null,
            courseId: $request->get('course_id') ? new \Modules\CourseManagement\Domain\ValueObjects\CourseId($request->get('course_id')) : null,
            startDate: $request->get('start_date') ? Carbon::parse($request->get('start_date')) : null,
            endDate: $request->get('end_date') ? Carbon::parse($request->get('end_date')) : null,
            status: $request->get('status'),
            page: $request->get('page', 1),
            perPage: $request->get('per_page', 15)
        );

        $attendances = $this->queryBus->handle($query);

        return view('attendancemanagement::index', compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('attendancemanagement::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MarkAttendanceRequest $request): RedirectResponse
    {
        $command = new \Modules\AttendanceManagement\Application\Commands\MarkAttendanceCommand(
            studentId: new \Modules\Shared\Domain\ValueObjects\UserId($request->input('student_id')),
            courseId: new \Modules\CourseManagement\Domain\ValueObjects\CourseId($request->input('course_id')),
            attendanceDate: Carbon::parse($request->input('attendance_date')),
            status: $request->input('status'),
            checkInTime: $request->input('check_in_time') ? Carbon::parse($request->input('check_in_time')) : null,
            checkOutTime: $request->input('check_out_time') ? Carbon::parse($request->input('check_out_time')) : null,
            notes: $request->input('notes'),
            recordedBy: new \Modules\Shared\Domain\ValueObjects\UserId(Auth::id())
        );

        $this->commandBus->dispatch($command);

        return redirect()->route('attendancemanagement.index')
            ->with('success', '出勤記錄已成功建立');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $query = new \Modules\AttendanceManagement\Application\Queries\GetAttendanceQuery(
            new \Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId($id)
        );

        $attendance = $this->queryBus->handle($query);

        if (!$attendance) {
            abort(404);
        }

        return view('attendancemanagement::show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $query = new \Modules\AttendanceManagement\Application\Queries\GetAttendanceQuery(
            new \Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId($id)
        );

        $attendance = $this->queryBus->handle($query);

        if (!$attendance) {
            abort(404);
        }

        return view('attendancemanagement::edit', compact('attendance'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAttendanceRequest $request, $id): RedirectResponse
    {
        $command = new \Modules\AttendanceManagement\Application\Commands\UpdateAttendanceCommand(
            attendanceId: new \Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId($id),
            status: $request->input('status'),
            checkInTime: $request->input('check_in_time') ? Carbon::parse($request->input('check_in_time')) : null,
            checkOutTime: $request->input('check_out_time') ? Carbon::parse($request->input('check_out_time')) : null,
            notes: $request->input('notes')
        );

        $this->commandBus->dispatch($command);

        return redirect()->route('attendancemanagement.index')
            ->with('success', '出勤記錄已成功更新');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $command = new \Modules\AttendanceManagement\Application\Commands\DeleteAttendanceCommand(
            new \Modules\AttendanceManagement\Domain\ValueObjects\AttendanceId($id)
        );

        $this->commandBus->dispatch($command);

        return redirect()->route('attendancemanagement.index')
            ->with('success', '出勤記錄已成功刪除');
    }

    /**
     * 顯示批次標記出勤表單
     */
    public function batchMarkForm()
    {
        // 取得課程列表供選擇 - 使用模組化的模型
        $courses = \Modules\CourseManagement\Infrastructure\Models\CourseModel::all();

        return view('attendancemanagement::batch-mark', compact('courses'));
    }

    /**
     * 處理批次標記出勤請求
     */
    public function batchMark(BatchMarkAttendanceRequest $request): RedirectResponse
    {
        $command = new \Modules\AttendanceManagement\Application\Commands\BatchMarkAttendanceCommand(
            courseId: new \Modules\CourseManagement\Domain\ValueObjects\CourseId($request->input('course_id')),
            attendanceDate: Carbon::parse($request->input('attendance_date')),
            studentAttendances: $request->input('student_attendances'),
            recordedBy: new \Modules\Shared\Domain\ValueObjects\UserId(Auth::id())
        );

        $results = $this->commandBus->dispatch($command);

        $successCount = count(array_filter($results, fn($result) => !isset($result['error'])));
        $errorCount = count($results) - $successCount;

        $message = "批次標記完成：成功 {$successCount} 筆";
        if ($errorCount > 0) {
            $message .= "，失敗 {$errorCount} 筆";
        }

        return redirect()->route('attendancemanagement.index')
            ->with('success', $message);
    }

    /**
     * 獲取課程學生列表（API）
     */
    public function getCourseStudents(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'date' => 'required|date'
        ]);

        $courseId = $request->input('course_id');
        $date = Carbon::parse($request->input('date'));

        // 獲取課程的學生列表 - 使用模組化的模型
        $course = \Modules\CourseManagement\Infrastructure\Models\CourseModel::find($courseId);

        if (!$course) {
            return response()->json(['success' => false, 'message' => '課程不存在']);
        }

        // 暫時返回空學生列表，實際應該通過報名關聯獲取
        $students = collect([]);

        return response()->json([
            'success' => true,
            'students' => $students
        ]);
    }

    /**
     * 顯示出勤統計報表
     */
    public function reports(Request $request)
    {
        $query = new \Modules\AttendanceManagement\Application\Queries\GetAttendanceStatisticsQuery(
            courseId: $request->get('course_id') ? new \Modules\CourseManagement\Domain\ValueObjects\CourseId($request->get('course_id')) : null,
            startDate: $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::now()->subMonth(),
            endDate: $request->get('end_date') ? Carbon::parse($request->get('end_date')) : Carbon::now(),
            groupBy: $request->get('group_by', 'course')
        );

        $statistics = $this->queryBus->handle($query);

        // 獲取課程列表供篩選
        $courses = \Modules\CourseManagement\Infrastructure\Models\CourseModel::all();

        return view('attendancemanagement::reports', compact('statistics', 'courses'));
    }

    /**
     * 匯出出勤報表
     */
    public function exportReport(Request $request)
    {
        $query = new \Modules\AttendanceManagement\Application\Queries\GetAttendanceStatisticsQuery(
            courseId: $request->get('course_id') ? new \Modules\CourseManagement\Domain\ValueObjects\CourseId($request->get('course_id')) : null,
            startDate: $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::now()->subMonth(),
            endDate: $request->get('end_date') ? Carbon::parse($request->get('end_date')) : Carbon::now(),
            groupBy: $request->get('group_by', 'course')
        );

        $statistics = $this->queryBus->handle($query);

        // 生成 CSV 檔案
        $filename = '出勤報表_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($statistics) {
            $file = fopen('php://output', 'w');

            // 寫入標題行
            fputcsv($file, [
                '課程名稱',
                '學生姓名',
                '出勤日期',
                '狀態',
                '簽到時間',
                '簽退時間',
                '備註',
                '記錄人員'
            ]);

            // 寫入資料行
            foreach ($statistics->getDetailedData() ?? [] as $row) {
                fputcsv($file, [
                    $row->course_name ?? 'N/A',
                    $row->student_name ?? 'N/A',
                    $row->attendance_date ?? 'N/A',
                    $this->getStatusText($row->status ?? ''),
                    $row->check_in_time ?? 'N/A',
                    $row->check_out_time ?? 'N/A',
                    $row->notes ?? '',
                    $row->recorder_name ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * 獲取狀態中文描述
     */
    private function getStatusText(string $status): string
    {
        return match($status) {
            'present' => '出席',
            'absent' => '缺席',
            'late' => '遲到',
            'excused' => '請假',
            default => '未知'
        };
    }
}
