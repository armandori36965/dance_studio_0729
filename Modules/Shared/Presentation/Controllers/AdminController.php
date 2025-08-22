<?php

namespace Modules\Shared\Presentation\Controllers;

use Illuminate\Http\Request;
use Modules\Shared\Presentation\Controllers\BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AdminController extends BaseController
{
    /**
     * 顯示管理後台儀表板
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        // 整合資料庫查詢，獲取真實統計資料
        $stats = [
            'total_students' => $this->getTotalStudents(),
            'attendance_rate' => $this->calculateAttendanceRate(),
            'active_courses' => $this->getActiveCourses(),
            'monthly_revenue' => $this->calculateMonthlyRevenue()
        ];

        // 獲取圖表資料
        $chartData = [
            'student_growth' => $this->getStudentGrowthData(),
            'attendance_trend' => $this->getAttendanceTrendData(),
            'revenue_chart' => $this->getRevenueChartData()
        ];

        return view('shared::admin.dashboard', compact('stats', 'chartData'));
    }

    /**
     * 顯示系統概覽頁面
     *
     * @return \Illuminate\View\View
     */
    public function overview()
    {
        return view('shared::admin.overview');
    }

    /**
     * 顯示系統設定頁面
     *
     * @return \Illuminate\View\View
     */
    public function settings()
    {
        return view('shared::admin.settings');
    }

    // ==================== 側邊欄選單對應的方法 ====================

    /**
     * 顯示 Widgets 頁面
     */
    public function widgets()
    {
        return view('shared::admin.widgets');
    }

    /**
     * 顯示 Layout Options 頁面
     */
    public function layoutOptions()
    {
        return view('shared::admin.layout-options');
    }

    /**
     * 顯示 Charts 頁面
     */
    public function charts()
    {
        return view('shared::admin.charts');
    }

    /**
     * 顯示 UI Elements 頁面
     */
    public function uiElements()
    {
        return view('shared::admin.ui-elements');
    }

    /**
     * 顯示 Forms 頁面
     */
    public function forms()
    {
        return view('shared::admin.forms');
    }

    /**
     * 顯示 Tables 頁面
     */
    public function tables()
    {
        return view('shared::admin.tables');
    }

    /**
     * 顯示 Calendar 頁面
     */
    public function calendar()
    {
        return view('shared::admin.calendar');
    }

    /**
     * 顯示 Gallery 頁面
     */
    public function gallery()
    {
        return view('shared::admin.gallery');
    }

    /**
     * 顯示 Kanban Board 頁面
     */
    public function kanbanBoard()
    {
        return view('shared::admin.kanban-board');
    }

    /**
     * 顯示 Mailbox 頁面
     */
    public function mailbox()
    {
        return view('shared::admin.mailbox');
    }

    /**
     * 顯示 Pages 頁面
     */
    public function pages()
    {
        return view('shared::admin.pages');
    }

    /**
     * 顯示 Extras 頁面
     */
    public function extras()
    {
        return view('shared::admin.extras');
    }

    /**
     * 顯示 Search 頁面
     */
    public function search()
    {
        return view('shared::admin.search');
    }

    /**
     * 顯示 Tabbed IFrame Plugin 頁面
     */
    public function tabbedIframe()
    {
        return view('shared::admin.tabbed-iframe');
    }

    /**
     * 顯示 Documentation 頁面
     */
    public function documentation()
    {
        return view('shared::admin.documentation');
    }

    /**
     * 顯示 Multi Level Example 頁面
     */
    public function multiLevelExample()
    {
        return view('shared::admin.multi-level-example');
    }

    /**
     * 顯示 Labels 頁面
     */
    public function labels()
    {
        return view('shared::admin.labels');
    }

    // ==================== 私有方法 ====================

    /**
     * 獲取總學員數
     *
     * @return int
     */
    private function getTotalStudents(): int
    {
        try {
            // 檢查是否有 users 表
            if (DB::getSchemaBuilder()->hasTable('users')) {
                return DB::table('users')
                    ->where('role', 'student')
                    ->where('status', 'active')
                    ->count();
            }

            // 如果沒有表，返回預設值
            return 150;
        } catch (\Exception $e) {
            // 記錄錯誤並返回預設值
            Log::error('獲取學員數失敗: ' . $e->getMessage());
            return 150;
        }
    }

    /**
     * 計算本月出勤率
     *
     * @return float
     */
    private function calculateAttendanceRate(): float
    {
        try {
            // 檢查是否有 attendance 表
            if (DB::getSchemaBuilder()->hasTable('attendance')) {
                $currentMonth = Carbon::now()->startOfMonth();

                $totalSessions = DB::table('attendance')
                    ->where('created_at', '>=', $currentMonth)
                    ->count();

                $attendedSessions = DB::table('attendance')
                    ->where('created_at', '>=', $currentMonth)
                    ->where('status', 'present')
                    ->count();

                return $totalSessions > 0 ? round(($attendedSessions / $totalSessions) * 100, 1) : 0;
            }

            return 53.0;
        } catch (\Exception $e) {
            Log::error('計算出勤率失敗: ' . $e->getMessage());
            return 53.0;
        }
    }

    /**
     * 獲取活躍課程數
     *
     * @return int
     */
    private function getActiveCourses(): int
    {
        try {
            // 檢查是否有 courses 表
            if (DB::getSchemaBuilder()->hasTable('courses')) {
                return DB::table('courses')
                    ->where('status', 'active')
                    ->count();
            }

            return 44;
        } catch (\Exception $e) {
            Log::error('獲取活躍課程數失敗: ' . $e->getMessage());
            return 44;
        }
    }

    /**
     * 計算本月收入
     *
     * @return float
     */
    private function calculateMonthlyRevenue(): float
    {
        try {
            // 檢查是否有 payments 表
            if (DB::getSchemaBuilder()->hasTable('payments')) {
                $currentMonth = Carbon::now()->startOfMonth();

                return DB::table('payments')
                    ->where('created_at', '>=', $currentMonth)
                    ->where('status', 'completed')
                    ->sum('amount');
            }

            return 65000.0;
        } catch (\Exception $e) {
            Log::error('計算月收入失敗: ' . $e->getMessage());
            return 65000.0;
        }
    }

    /**
     * 獲取學員成長資料
     *
     * @return array
     */
    private function getStudentGrowthData(): array
    {
        // 模擬學員成長資料
        return [
            'labels' => ['1月', '2月', '3月', '4月', '5月', '6月'],
            'data' => [120, 135, 142, 148, 155, 162]
        ];
    }

    /**
     * 獲取出勤趨勢資料
     *
     * @return array
     */
    private function getAttendanceTrendData(): array
    {
        // 模擬出勤趨勢資料
        return [
            'labels' => ['週一', '週二', '週三', '週四', '週五', '週六', '週日'],
            'data' => [85, 78, 92, 88, 95, 82, 75]
        ];
    }

    /**
     * 獲取收入圖表資料
     *
     * @return array
     */
    private function getRevenueChartData(): array
    {
        // 模擬收入圖表資料
        return [
            'labels' => ['1月', '2月', '3月', '4月', '5月', '6月'],
            'data' => [45000, 52000, 48000, 61000, 58000, 65000]
        ];
    }
}
