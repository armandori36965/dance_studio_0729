<?php

namespace Modules\Shared\Presentation\Controllers;

use Illuminate\Http\Request;
use Modules\Shared\Presentation\Controllers\BaseController;

class AdminController extends BaseController
{
    /**
     * 顯示管理後台儀表板
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        // 這裡可以添加儀表板所需的數據
        $stats = [
            'total_students' => 150,
            'attendance_rate' => 53,
            'active_courses' => 44,
            'monthly_revenue' => 65
        ];

        return view('shared::admin.dashboard', compact('stats'));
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
}
