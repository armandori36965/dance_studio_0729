<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    @include('shared::components.sidebar.brand')

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        @include('shared::components.sidebar.user-panel')

        <!-- SidebarSearch Form -->
        @include('shared::components.sidebar.search')

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
       with font-awesome or any other icon font library -->

                {{-- 儀表板選單 - 所有已登入用戶都可看到 --}}
                @if (auth()->check())
                    @include('shared::components.sidebar.dashboard-nav')
                @endif

                {{-- 業務模組選單 - 根據權限顯示 --}}
                @if (auth()->check() &&
                        auth()->user()->hasAnyPermission(['usermanagement.view', 'usermanagement.list', 'usermanagement.create']))
                    <li class="nav-header">業務管理</li>
                @endif

                {{-- 用戶管理選單 --}}
                @if (auth()->check() &&
                        auth()->user()->hasAnyPermission(['usermanagement.view', 'usermanagement.list', 'usermanagement.create']))
                    @include('shared::components.sidebar.user-management-nav')
                @endif

                {{-- 校區管理選單 --}}
                @if (auth()->check() &&
                        auth()->user()->hasAnyPermission(['campusmanagement.view', 'campusmanagement.list', 'campusmanagement.create']))
                    @include('shared::components.sidebar.campus-management-nav')
                @endif

                {{-- 課程管理選單 --}}
                @if (auth()->check() &&
                        auth()->user()->hasAnyPermission(['coursemanagement.view', 'coursemanagement.list', 'coursemanagement.create']))
                    @include('shared::components.sidebar.course-management-nav')
                @endif

                {{-- 出勤管理選單 --}}
                @if (auth()->check() &&
                        auth()->user()->hasAnyPermission(['attendancemanagement.view', 'attendancemanagement.list', 'attendancemanagement.mark']))
                    @include('shared::components.sidebar.attendance-management-nav')
                @endif

                {{-- 財務管理選單 --}}
                @if (auth()->check() &&
                        auth()->user()->hasAnyPermission(['financialmanagement.view', 'financialmanagement.list', 'financialmanagement.create']))
                    @include('shared::components.sidebar.financial-management-nav')
                @endif

                {{-- 報表系統選單 --}}
                @if (auth()->check() &&
                        auth()->user()->hasAnyPermission(['reporting.view', 'reporting.export']))
                    @include('shared::components.sidebar.reporting-nav')
                @endif

                {{-- 系統管理選單 - 僅管理員可見 --}}
                @if (auth()->check() &&
                        auth()->user()->hasAnyPermission(['systemadministration.view', 'systemadministration.config']))
                    @include('shared::components.sidebar.system-administration-nav')
                @endif

                {{-- 用戶功能選單 - 所有已登入用戶都可看到 --}}
                @if (auth()->check())
                    <!-- 用戶功能 -->
                    <li class="nav-header">用戶功能</li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>個人資料</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-key"></i>
                            <p>修改密碼</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="confirmLogout(); return false;">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>登出系統</p>
                        </a>
                    </li>

                    {{-- 學生/家長專用功能 --}}
                    @if (auth()->user()->hasRole(['student', 'parent']))
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-calendar-check"></i>
                                <p>
                                    出勤管理
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>出勤記錄</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>統計報表</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-dollar-sign"></i>
                                <p>
                                    財務管理
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>收費記錄</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>財務報表</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    {{-- 系統功能選單 - 管理員可見 --}}
                    @if (auth()->user()->hasAnyRole(['admin', 'super_admin']))
                        <li class="nav-header">系統功能</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-cog"></i>
                                <p>系統設定</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-chart-pie"></i>
                                <p>統計分析</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-file-alt"></i>
                                <p>報表中心</p>
                            </a>
                        </li>
                    @endif
                @endif
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
