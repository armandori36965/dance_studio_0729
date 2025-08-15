<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', '舞蹈工作室管理系統')</title>

    <!-- Google Font: Source Sans 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/adminlte.min.css') }}">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css">

    <!-- 自定義樣式 -->
    @yield('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
        <!--begin::Header-->
        <nav class="app-header navbar navbar-expand bg-body">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Start Navbar Links-->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a href="{{ route('dashboard') }}" class="nav-link">首頁</a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a href="#" class="nav-link">聯絡我們</a>
                    </li>
                </ul>
                <!--end::Start Navbar Links-->
                <!--begin::End Navbar Links-->
                <ul class="navbar-nav ms-auto">
                    <!--begin::Navbar Search-->
                    <li class="nav-item">
                        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                            <i class="bi bi-search"></i>
                        </a>
                    </li>
                    <!--end::Navbar Search-->
                    <!--begin::Messages Dropdown Menu-->
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-bs-toggle="dropdown" href="#">
                            <i class="bi bi-chat-text"></i>
                            <span class="navbar-badge badge text-bg-danger">3</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <a href="#" class="dropdown-item">
                                <!--begin::Message-->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('admin/assets/assets/img/user1-128x128.jpg') }}"
                                            alt="User Avatar" class="img-size-50 rounded-circle me-3" />
                                    </div>
                                    <div class="flex-grow-1">
                                        <h3 class="dropdown-item-title">
                                            張老師
                                            <span class="float-end fs-7 text-danger">
                                                <i class="bi bi-star-fill"></i>
                                            </span>
                                        </h3>
                                        <p class="fs-7">課程安排確認</p>
                                        <p class="fs-7 text-secondary">
                                            <i class="bi bi-clock-fill me-1"></i> 4 小時前
                                        </p>
                                    </div>
                                </div>
                                <!--end::Message-->
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <!--begin::Message-->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('admin/assets/assets/img/user8-128x128.jpg') }}"
                                            alt="User Avatar" class="img-size-50 rounded-circle me-3" />
                                    </div>
                                    <div class="flex-grow-1">
                                        <h3 class="dropdown-item-title">
                                            李同學
                                            <span class="float-end fs-7 text-secondary">
                                                <i class="bi bi-star-fill"></i>
                                            </span>
                                        </h3>
                                        <p class="fs-7">我想報名下週的課程</p>
                                        <p class="fs-7 text-secondary">
                                            <i class="bi bi-clock-fill me-1"></i> 2 小時前
                                        </p>
                                    </div>
                                </div>
                                <!--end::Message-->
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item dropdown-footer">查看所有訊息</a>
                        </div>
                    </li>
                    <!--end::Messages Dropdown Menu-->
                    <!--begin::Notifications Dropdown Menu-->
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-bs-toggle="dropdown" href="#">
                            <i class="bi bi-bell-fill"></i>
                            <span class="navbar-badge badge text-bg-warning">15</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <span class="dropdown-item dropdown-header">15 個通知</span>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-envelope me-2"></i> 4 個新訊息
                                <span class="float-end text-secondary fs-7">3 分鐘</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-people-fill me-2"></i> 8 個好友請求
                                <span class="float-end text-secondary fs-7">12 小時</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-file-earmark-fill me-2"></i> 3 個新報告
                                <span class="float-end text-secondary fs-7">2 天</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item dropdown-footer">查看所有通知</a>
                        </div>
                    </li>
                    <!--end::Notifications Dropdown Menu-->
                    <!--begin::Fullscreen Toggle-->
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                        </a>
                    </li>
                    <!--end::Fullscreen Toggle-->
                    <!--begin::User Menu Dropdown-->
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ asset('admin/assets/assets/img/user2-160x160.jpg') }}"
                                class="user-image rounded-circle shadow" alt="User Image" />
                            <span class="d-none d-md-inline">管理員</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <!--begin::User Image-->
                            <li class="user-header text-bg-primary">
                                <img src="{{ asset('admin/assets/assets/img/user2-160x160.jpg') }}"
                                    class="rounded-circle shadow" alt="User Image" />
                                <p>
                                    系統管理員
                                    <small>舞蹈工作室管理系統</small>
                                </p>
                            </li>
                            <!--end::User Image-->
                            <!--begin::Menu Body-->
                            <li class="user-body">
                                <!--begin::Row-->
                                <div class="row">
                                    <div class="col-4 text-center"><a href="#">學員</a></div>
                                    <div class="col-4 text-center"><a href="#">課程</a></div>
                                    <div class="col-4 text-center"><a href="#">收入</a></div>
                                </div>
                                <!--end::Row-->
                            </li>
                            <!--end::Menu Body-->
                            <!--begin::Menu Footer-->
                            <li class="user-footer">
                                <a href="#" class="btn btn-default btn-flat">個人資料</a>
                                <a href="#" class="btn btn-default btn-flat float-end">登出</a>
                            </li>
                            <!--end::Menu Footer-->
                        </ul>
                    </li>
                    <!--end::User Menu Dropdown-->
                </ul>
                <!--end::End Navbar Links-->
            </div>
            <!--end::Container-->
        </nav>
        <!--end::Header-->
        <!--begin::Sidebar-->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <!--begin::Sidebar Brand-->
            <div class="sidebar-brand">
                <!--begin::Brand Link-->
                <a href="{{ route('dashboard') }}" class="brand-link">
                    <!--begin::Brand Image-->
                    <img src="{{ asset('admin/assets/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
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
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">
                        <!-- 儀表板 -->
                        <li class="nav-item {{ request()->routeIs('dashboard') ? 'menu-open' : '' }}">
                            <a href="{{ route('dashboard') }}"
                                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>儀表板</p>
                            </a>
                        </li>

                        <!-- 用戶管理 -->
                        @can('usermanagement.view')
                            <li class="nav-item {{ request()->routeIs('usermanagement.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                    class="nav-link {{ request()->routeIs('usermanagement.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>
                                        用戶管理
                                        <i class="nav-arrow bi bi-chevron-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('usermanagement.users.index') }}"
                                            class="nav-link {{ request()->routeIs('usermanagement.users.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>用戶列表</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('usermanagement.roles.index') }}"
                                            class="nav-link {{ request()->routeIs('usermanagement.roles.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>角色管理</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan

                        <!-- 校區管理 -->
                        @can('campusmanagement.view')
                            <li class="nav-item {{ request()->routeIs('campusmanagement.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                    class="nav-link {{ request()->routeIs('campusmanagement.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-building"></i>
                                    <p>
                                        校區管理
                                        <i class="nav-arrow bi bi-chevron-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('campusmanagement.campuses.index') }}"
                                            class="nav-link {{ request()->routeIs('campusmanagement.campuses.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>校區列表</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan

                        <!-- 課程管理 -->
                        @can('coursemanagement.view')
                            <li class="nav-item {{ request()->routeIs('coursemanagement.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                    class="nav-link {{ request()->routeIs('coursemanagement.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-book"></i>
                                    <p>
                                        課程管理
                                        <i class="nav-arrow bi bi-chevron-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('coursemanagement.courses.index') }}"
                                            class="nav-link {{ request()->routeIs('coursemanagement.courses.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>課程列表</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan

                        <!-- 考勤管理 -->
                        @can('attendancemanagement.view')
                            <li class="nav-item {{ request()->routeIs('attendancemanagement.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                    class="nav-link {{ request()->routeIs('attendancemanagement.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-calendar-check"></i>
                                    <p>
                                        考勤管理
                                        <i class="nav-arrow bi bi-chevron-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('attendancemanagement.attendance.index') }}"
                                            class="nav-link {{ request()->routeIs('attendancemanagement.attendance.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>考勤記錄</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan

                        <!-- 財務管理 -->
                        @can('financialmanagement.view')
                            <li class="nav-item {{ request()->routeIs('financialmanagement.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                    class="nav-link {{ request()->routeIs('financialmanagement.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-currency-dollar"></i>
                                    <p>
                                        財務管理
                                        <i class="nav-arrow bi bi-chevron-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('financialmanagement.finance.index') }}"
                                            class="nav-link {{ request()->routeIs('financialmanagement.finance.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>財務記錄</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan

                        <!-- 系統管理 -->
                        @can('systemadministration.view')
                            <li class="nav-item {{ request()->routeIs('systemadministration.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                    class="nav-link {{ request()->routeIs('systemadministration.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-gear"></i>
                                    <p>
                                        系統管理
                                        <i class="nav-arrow bi bi-chevron-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('systemadministration.system.settings') }}"
                                            class="nav-link {{ request()->routeIs('systemadministration.system.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-circle"></i>
                                            <p>系統設定</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan
                    </ul>
                    <!--end::Sidebar Menu-->
                </nav>
            </div>
            <!--end::Sidebar Wrapper-->
        </aside>
        <!--end::Sidebar-->
        <!--begin::App Main-->
        <main class="app-main">
            <!--begin::App Content Header-->
            <div class="app-content-header">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('page_title', '儀表板')</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">首頁</a></li>
                                @yield('breadcrumb')
                            </ol>
                        </div>
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::App Content Header-->
            <!--begin::App Content-->
            <div class="app-content">
                <!--begin::Container-->
                <div class="container-fluid">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
                <!--end::Container-->
            </div>
            <!--end::App Content-->
        </main>
        <!--end::App Main-->
        <!--begin::Footer-->
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">
                舞蹈工作室管理系統 v1.0
            </div>
            <strong>Copyright &copy; {{ date('Y') }} <a href="#">舞蹈工作室</a>.</strong> All rights reserved.
        </footer>
        <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->

    <!--begin::Scripts-->
    <!--begin::Required Plugin(AdminLTE)-->
    <script src="{{ asset('admin/assets/js/adminlte.min.js') }}"></script>
    <!--end::Required Plugin(AdminLTE)-->

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>

    <!-- 自定義腳本 -->
    @yield('scripts')

    <script>
        // 自動隱藏警告訊息
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                });
            }, 5000);
        });

        // 側邊欄初始化
        document.addEventListener('DOMContentLoaded', function() {
            // 初始化側邊欄展開/收合功能
            const sidebarItems = document.querySelectorAll('.sidebar-menu .nav-item');
            sidebarItems.forEach(function(item) {
                const link = item.querySelector('.nav-link');
                const submenu = item.querySelector('.nav-treeview');

                if (submenu) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();

                        // 切換展開狀態
                        if (item.classList.contains('menu-open')) {
                            item.classList.remove('menu-open');
                        } else {
                            item.classList.add('menu-open');
                        }
                    });
                }
            });
        });

        // SweetAlert2 設定
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        // 成功訊息
        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ session('success') }}'
            });
        @endif

        // 錯誤訊息
        @if (session('error'))
            Toast.fire({
                icon: 'error',
                title: '{{ session('error') }}'
            });
        @endif
    </script>
    <!--end::Scripts-->
</body>

</html>
