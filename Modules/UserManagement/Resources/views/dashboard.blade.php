<!DOCTYPE html>
<html lang="zh-TW">
<!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ $title ?? '用戶管理系統' }} | 舞蹈工作室管理系統</title>
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="{{ $title ?? '用戶管理系統' }}" />
    <meta name="author" content="Dance Studio" />
    <meta name="description" content="專業的舞蹈工作室用戶管理系統" />
    <!--end::Primary Meta Tags-->
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/adminlte.css') }}" />
    <!--end::Required Plugin(AdminLTE)-->
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
</head>
<!--end::Head-->
<!--begin::Body-->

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
                        <a href="/admin" class="nav-link">首頁</a>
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
                                <div class="d-flex">
                                    <img src="{{ asset('admin/assets/assets/img/user1-128x128.jpg') }}"
                                        alt="User Avatar" class="img-size-50 me-3 img-circle" />
                                    <div class="media-body">
                                        <h3 class="dropdown-item-title">
                                            張老師
                                            <span class="float-end text-sm text-danger"><i
                                                    class="bi bi-star"></i></span>
                                        </h3>
                                        <p class="text-sm">課程安排確認</p>
                                        <p class="text-sm text-muted"><i class="bi bi-clock me-1"></i> 4 小時前</p>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item dropdown-footer">查看所有訊息</a>
                        </div>
                    </li>
                    <!--end::Messages Dropdown Menu-->
                    <!--begin::Notifications Dropdown Menu-->
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-bs-toggle="dropdown" href="#">
                            <i class="bi bi-bell"></i>
                            <span class="navbar-badge badge text-bg-warning">15</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <span class="dropdown-item dropdown-header">15 個通知</span>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-envelope me-2"></i> 4 個新訊息
                                <span class="float-end text-muted text-sm">3 分鐘</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item dropdown-footer">查看所有通知</a>
                        </div>
                    </li>
                    <!--end::Notifications Dropdown Menu-->
                    <!--begin::User Dropdown Menu-->
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ asset('admin/assets/assets/img/user2-160x160.jpg') }}"
                                class="user-image img-circle elevation-2" alt="User Image" />
                            <span class="d-none d-md-inline">管理員</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <!-- User image -->
                            <li class="user-header bg-primary">
                                <img src="{{ asset('admin/assets/assets/img/user2-160x160.jpg') }}"
                                    class="img-circle elevation-2" alt="User Image" />
                                <div class="user-info">
                                    <a href="#" class="d-block">管理員</a>
                                    <small>系統管理員</small>
                                </div>
                            </li>
                            <!-- Menu Footer-->
                            <li class="user-footer">
                                <a href="#" class="btn btn-default btn-flat">個人資料</a>
                                <a href="/logout" class="btn btn-default btn-flat float-end">登出</a>
                            </li>
                        </ul>
                    </li>
                    <!--end::User Dropdown Menu-->
                </ul>
                <!--end::End Navbar Links-->
            </div>
            <!--end::Container-->
        </nav>
        <!--end::Header-->
        <!--begin::Sidebar-->
        <aside class="app-sidebar bg-body-secondary">
            <!--begin::Sidebar Brand-->
            <div class="sidebar-brand">
                <a href="/admin" class="brand-link">
                    <span class="brand-text fw-light">舞蹈工作室管理系統</span>
                </a>
            </div>
            <!--end::Sidebar Brand-->
            <!--begin::Sidebar Wrapper-->
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">
                        <!--begin::Dashboard-->
                        <li class="nav-item">
                            <a href="/admin" class="nav-link">
                                <i class="bi bi-speedometer2 nav-icon"></i>
                                <p>儀表板</p>
                            </a>
                        </li>
                        <!--end::Dashboard-->
                        <!--begin::User Management-->
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link active">
                                <i class="bi bi-people nav-icon"></i>
                                <p>
                                    用戶管理
                                    <i class="bi bi-chevron-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('usermanagement.users.index') }}" class="nav-link">
                                        <i class="bi bi-circle nav-icon"></i>
                                        <p>用戶列表</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('usermanagement.roles.index') }}" class="nav-link">
                                        <i class="bi bi-circle nav-icon"></i>
                                        <p>角色管理</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('usermanagement.permissions.index') }}" class="nav-link">
                                        <i class="bi bi-circle nav-icon"></i>
                                        <p>權限管理</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!--end::User Management-->
                        <!--begin::Campus Management-->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="bi bi-building nav-icon"></i>
                                <p>
                                    校區管理
                                    <i class="bi bi-chevron-left right"></i>
                                </p>
                            </a>
                        </li>
                        <!--end::Campus Management-->
                        <!--begin::Course Management-->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="bi bi-calendar3 nav-icon"></i>
                                <p>
                                    課程管理
                                    <i class="bi bi-chevron-left right"></i>
                                </p>
                            </a>
                        </li>
                        <!--end::Course Management-->
                        <!--begin::Attendance Management-->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="bi bi-clipboard-check nav-icon"></i>
                                <p>
                                    考勤管理
                                    <i class="bi bi-chevron-left right"></i>
                                </p>
                            </a>
                        </li>
                        <!--end::Attendance Management-->
                        <!--begin::Financial Management-->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="bi bi-cash-stack nav-icon"></i>
                                <p>
                                    財務管理
                                    <i class="bi bi-chevron-left right"></i>
                                </p>
                            </a>
                        </li>
                        <!--end::Financial Management-->
                    </ul>
                </nav>
            </div>
            <!--end::Sidebar Wrapper-->
        </aside>
        <!--end::Sidebar-->
        <!--begin::Main-->
        <main class="main-content">
            <!--begin::Content Header-->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">{{ $title ?? '用戶管理系統' }}</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="/admin">首頁</a></li>
                                <li class="breadcrumb-item active">{{ $title ?? '用戶管理' }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Content Header-->
            <!--begin::Content-->
            <div class="content">
                <div class="container-fluid">
                    <!--begin::Row-->
                    <div class="row">
                        <!--begin::Module Status Card-->
                        <div class="col-lg-6">
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="bi bi-info-circle me-2"></i>
                                        模組資訊
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>模組名稱：</strong>{{ $module ?? 'UserManagement' }}</p>
                                            <p><strong>狀態：</strong>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    {{ $status ?? 'active' }}
                                                </span>
                                            </p>
                                            <p><strong>載入時間：</strong>{{ now()->format('Y-m-d H:i:s') }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="text-center">
                                                <i class="bi bi-people text-primary" style="font-size: 3rem;"></i>
                                                <p class="mt-2 text-muted">用戶管理模組</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Module Status Card-->
                        <!--begin::Quick Actions Card-->
                        <div class="col-lg-6">
                            <div class="card card-success card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="bi bi-lightning me-2"></i>
                                        快速操作
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('usermanagement.users.index') }}" class="btn btn-primary">
                                            <i class="bi bi-people me-2"></i>
                                            用戶管理
                                        </a>
                                        <a href="{{ route('usermanagement.roles.index') }}" class="btn btn-success">
                                            <i class="bi bi-person-badge me-2"></i>
                                            角色管理
                                        </a>
                                        <a href="{{ route('usermanagement.permissions.index') }}"
                                            class="btn btn-warning">
                                            <i class="bi bi-shield-lock me-2"></i>
                                            權限管理
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Quick Actions Card-->
                    </div>
                    <!--end::Row-->

                    <!--begin::Row-->
                    <div class="row">
                        <!--begin::API Status Card-->
                        <div class="col-12">
                            <div class="card card-info card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="bi bi-code-slash me-2"></i>
                                        API 狀態
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>API 端點：</strong><code>/usermanagement</code></p>
                                            <p><strong>狀態：</strong>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    正常運作
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <a href="{{ route('usermanagement.status') }}"
                                                class="btn btn-outline-info" target="_blank">
                                                <i class="bi bi-arrow-up-right-square me-2"></i>
                                                查看 API 回應
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::API Status Card-->
                    </div>
                    <!--end::Row-->
                </div>
            </div>
            <!--end::Content-->
        </main>
        <!--end::Main-->
        <!--begin::Footer-->
        <footer class="main-footer">
            <div class="float-end d-none d-sm-inline">
                基於 Laravel + DDD 架構開發
            </div>
            <strong>Copyright &copy; 2025 <a href="#">舞蹈工作室管理系統</a>.</strong> All rights reserved.
        </footer>
        <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::JS-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-0GgxrshupmhqaJzJwv0Wux8LlS9IJJ4pVvCk9NqQK1I=" crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <script src="{{ asset('admin/assets/js/adminlte.js') }}"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!--end::JS-->
</body>
<!--end::Body-->

</html>
