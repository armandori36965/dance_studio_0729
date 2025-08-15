<?php

namespace Modules\Shared\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Shared\Presentation\Controllers\BaseController;
use Carbon\Carbon;
use Modules\Shared\Application\Queries\GetDashboardStatsQuery;
use Modules\Shared\Application\Queries\GetCampusCoursesQuery;
use Modules\Shared\Application\Queries\GetFinancialReportQuery;
use Modules\Shared\Infrastructure\Bus\CommandBus;
use Modules\Shared\Infrastructure\Bus\QueryBus;
use Modules\Shared\Infrastructure\Bus\EventBus;

class DashboardController extends BaseController
{
    public function __construct(
        CommandBus $commandBus,
        QueryBus $queryBus,
        EventBus $eventBus
    ) {
        parent::__construct($commandBus, $queryBus, $eventBus);
    }

    /**
     * 取得儀表板統計資料
     */
    public function stats(Request $request): JsonResponse
    {
        $query = new GetDashboardStatsQuery(
            startDate: $request->get('start_date'),
            endDate: $request->get('end_date')
        );

        $stats = $this->queryBus->dispatch($query);

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * 取得校務事件
     */
    public function events(Request $request): JsonResponse
    {
        // 暫時返回模擬資料
        $events = [
            [
                'id' => 1,
                'type' => 'course_created',
                'title' => '新課程建立',
                'description' => '基礎芭蕾課程已建立',
                'created_at' => Carbon::now()->subHours(2)->format('Y-m-d H:i:s')
            ],
            [
                'id' => 2,
                'type' => 'payment_received',
                'title' => '付款完成',
                'description' => '陳同學完成課程付款',
                'created_at' => Carbon::now()->subHours(4)->format('Y-m-d H:i:s')
            ],
            [
                'id' => 3,
                'type' => 'attendance_recorded',
                'title' => '考勤記錄',
                'description' => '今日考勤記錄完成',
                'created_at' => Carbon::now()->subHours(6)->format('Y-m-d H:i:s')
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * 取得校區課程
     */
    public function campusCourses(Request $request): JsonResponse
    {
        $query = new GetCampusCoursesQuery(
            campusId: $request->get('campus_id'),
            limit: $request->get('limit', 10)
        );

        $courses = $this->queryBus->dispatch($query);

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    /**
     * 取得財務報表
     */
    public function financialReport(Request $request): JsonResponse
    {
        $query = new GetFinancialReportQuery(
            startDate: $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d')),
            endDate: $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d')),
            campusId: $request->get('campus_id')
        );

        $report = $this->queryBus->dispatch($query);

        return response()->json([
            'success' => true,
            'data' => $report
        ]);
    }
}
