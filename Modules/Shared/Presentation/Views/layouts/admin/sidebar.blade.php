<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="{{ route('dashboard') }}" class="brand-link">
            <!--begin::Brand Image-->
            <img src="{{ asset('admin/assets/assets/img/AdminLTELogo.png') }}" alt="舞蹈工作室 Logo"
                class="brand-image opacity-75 shadow" />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">舞蹈工作室</span>
            <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->

    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

                <!-- 儀表板 -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>儀表板</p>
                    </a>
                </li>

                <!-- 用戶管理 -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>
                            用戶管理
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('usermanagement.users.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>用戶列表</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('usermanagement.users.create') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>新增用戶</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 課程管理 -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-calendar-event"></i>
                        <p>
                            課程管理
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('coursemanagement.courses.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>課程列表</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('coursemanagement.courses.create') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>新增課程</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 校區管理 -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-building"></i>
                        <p>
                            校區管理
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('campusmanagement.campuses.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>校區列表</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('campusmanagement.campuses.create') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>新增校區</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 出勤管理 -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-clipboard-check"></i>
                        <p>
                            出勤管理
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('attendancemanagement.attendance.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>出勤記錄</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('attendancemanagement.attendance.mark') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>點名</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 財務管理 -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-cash-coin"></i>
                        <p>
                            財務管理
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('financialmanagement.finance.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>財務記錄</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('financialmanagement.finance.reports') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>財務報表</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- 系統管理 -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-gear"></i>
                        <p>
                            系統管理
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('systemadministration.system.settings') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>系統設定</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('systemadministration.system.logs') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>系統日誌</p>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->
