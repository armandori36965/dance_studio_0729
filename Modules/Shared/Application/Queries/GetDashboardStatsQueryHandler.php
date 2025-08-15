<?php

namespace Modules\Shared\Application\Queries;

use Modules\Shared\Application\QueryHandler;
use Modules\Shared\Application\Query;
use Modules\Shared\Domain\Entities\User;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\FinancialManagement\Domain\Entities\Payment;
use Modules\AttendanceManagement\Domain\Entities\Attendance;
use Carbon\Carbon;

/**
 * 儀表板統計查詢處理器
 */
class GetDashboardStatsQueryHandler extends QueryHandler
{
    public function handle(Query $query): array
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        
        return [
            'total_students' => User::where('role', 'student')->count(),
            'total_courses' => Course::where('status', 'active')->count(),
            'monthly_income' => Payment::where('status', 'completed')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->sum('amount'),
            'today_attendance' => Attendance::whereDate('created_at', $now->toDateString())->count(),
        ];
    }
}
