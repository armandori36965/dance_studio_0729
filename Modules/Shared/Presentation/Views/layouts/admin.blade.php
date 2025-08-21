<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - @yield('title', '管理後台')</title>

    <!-- Google 字體：Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome 圖示 -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet"
        href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ asset('plugins/jqvmap/jqvmap.min.css') }}">
    <!-- 主題樣式 -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('plugins/summernote/summernote-bs4.min.css') }}">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.4/dist/sweetalert2.min.css">

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- 載入動畫 -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="舞蹈工作室標誌" height="60"
                width="60">
        </div>

        <!-- 導航欄 -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- 左側導航連結 -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">首頁</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="#" class="nav-link">聯絡我們</a>
                </li>
            </ul>

            <!-- 右側導航連結 -->
            <ul class="navbar-nav ml-auto">
                <!-- 導航搜尋 -->
                <li class="nav-item">
                    <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                        <i class="fas fa-search"></i>
                    </a>
                    <div class="navbar-search-block">
                        <form class="form-inline">
                            <div class="input-group input-group-sm">
                                <input class="form-control form-control-navbar" type="search" placeholder="搜尋"
                                    aria-label="搜尋">
                                <div class="input-group-append">
                                    <button class="btn btn-navbar" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </li>

                <!-- 訊息下拉選單 -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-comments"></i>
                        <span class="badge badge-danger navbar-badge">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <a href="#" class="dropdown-item">
                            <!-- 訊息開始 -->
                            <div class="media">
                                <img src="{{ asset('dist/img/user1-128x128.jpg') }}" alt="用戶頭像"
                                    class="img-size-50 mr-3 img-circle">
                                <div class="media-body">
                                    <h3 class="dropdown-item-title">
                                        系統管理員
                                        <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                                    </h3>
                                    <p class="text-sm">歡迎使用舞蹈工作室管理系統</p>
                                    <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 小時前</p>
                                </div>
                            </div>
                            <!-- 訊息結束 -->
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">查看所有訊息</a>
                    </div>
                </li>

                <!-- 通知下拉選單 -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-warning navbar-badge">15</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <span class="dropdown-item dropdown-header">15 通知</span>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-envelope mr-2"></i> 4 新訊息
                            <span class="float-right text-muted text-sm">3 分鐘</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-users mr-2"></i> 8 好友請求
                            <span class="float-right text-muted text-sm">12 小時</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-file mr-2"></i> 3 新報告
                            <span class="float-right text-muted text-sm">2 天</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">查看所有通知</a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true"
                        href="#" role="button">
                        <i class="fas fa-th-large"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- 主要側邊欄容器 -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- 品牌標誌 -->
            <a href="{{ route('admin.dashboard') }}" class="brand-link">
                <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="舞蹈工作室標誌"
                    class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">舞蹈工作室管理系統</span>
            </a>

            <!-- 側邊欄 -->
            <div class="sidebar">
                <!-- 側邊欄用戶面板（可選） -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2"
                            alt="用戶頭像">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block">{{ auth()->user()->name ?? '管理員' }}</a>
                    </div>
                </div>

                <!-- 側邊欄搜尋表單 -->
                <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                        <input class="form-control form-control-sidebar" type="search" placeholder="搜尋"
                            aria-label="搜尋">
                        <div class="input-group-append">
                            <button class="btn btn-sidebar">
                                <i class="fas fa-search fa-fw"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 側邊欄選單 -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- 使用 .nav-icon 類別為連結添加圖示，可使用 font-awesome 或其他圖示字體庫 -->
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    儀表板
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>主要儀表板</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>統計分析</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>報表中心</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    使用者管理
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>用戶列表</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>角色管理</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>權限設定</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-building"></i>
                                <p>
                                    校區管理
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>校區列表</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>教室管理</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-book"></i>
                                <p>
                                    課程管理
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>課程列表</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>課程排程</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>教師管理</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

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
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- 內容包裝器，包含頁面內容 -->
        <div class="content-wrapper">
            <!-- 內容標題（頁面標題） -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">@yield('page_title', '頁面標題')</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">首頁</a></li>
                                @yield('breadcrumb')
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- 主要內容 -->
            @yield('content')
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <!-- 控制側邊欄 -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- 控制側邊欄內容 -->
            <div class="p-3">
                <h5>主題設定</h5>
                <hr>
                
                <!-- 深色模式 -->
                <div class="form-group">
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                        <input type="checkbox" class="custom-control-input" id="darkMode">
                        <label class="custom-control-label" for="darkMode">深色模式</label>
                    </div>
                </div>
                
                <hr>
                <h5>頁首選項</h5>
                
                <!-- 固定頁首 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="fixedHeader">
                        <label class="custom-control-label" for="fixedHeader">固定頁首</label>
                    </div>
                </div>
                
                <!-- 下拉選單傳統偏移 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="dropdownLegacyOffset">
                        <label class="custom-control-label" for="dropdownLegacyOffset">下拉選單傳統偏移</label>
                    </div>
                </div>
                
                <!-- 無邊框 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="noBorder">
                        <label class="custom-control-label" for="noBorder">無邊框</label>
                    </div>
                </div>
                
                <hr>
                <h5>側邊欄選項</h5>
                
                <!-- 側邊欄收合 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="sidebarCollapse" checked>
                        <label class="custom-control-label" for="sidebarCollapse">側邊欄收合</label>
                    </div>
                </div>
                
                <!-- 固定側邊欄 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="fixedSidebar">
                        <label class="custom-control-label" for="fixedSidebar">固定側邊欄</label>
                    </div>
                </div>
                
                <!-- 側邊欄迷你模式 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="sidebarMini">
                        <label class="custom-control-label" for="sidebarMini">側邊欄迷你模式</label>
                    </div>
                </div>
                
                <!-- 側邊欄迷你 MD -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="sidebarMiniMd">
                        <label class="custom-control-label" for="sidebarMiniMd">側邊欄迷你 MD</label>
                    </div>
                </div>
                
                <!-- 側邊欄迷你 XS -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="sidebarMiniXs">
                        <label class="custom-control-label" for="sidebarMiniXs">側邊欄迷你 XS</label>
                    </div>
                </div>
                
                <!-- 導航扁平樣式 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="navFlatStyle">
                        <label class="custom-control-label" for="navFlatStyle">導航扁平樣式</label>
                    </div>
                </div>
                
                <!-- 導航傳統樣式 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="navLegacyStyle">
                        <label class="custom-control-label" for="navLegacyStyle">導航傳統樣式</label>
                    </div>
                </div>
                
                <!-- 導航緊湊 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="navCompact">
                        <label class="custom-control-label" for="navCompact">導航緊湊</label>
                    </div>
                </div>
                
                <!-- 導航子項目縮排 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="navChildIndent">
                        <label class="custom-control-label" for="navChildIndent">導航子項目縮排</label>
                    </div>
                </div>
                
                <!-- 收合時隱藏子導航 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="navChildHideOnCollapse">
                        <label class="custom-control-label" for="navChildHideOnCollapse">收合時隱藏子導航</label>
                    </div>
                </div>
                
                <!-- 停用懸停/焦點自動展開 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="disableHoverFocusAutoExpand">
                        <label class="custom-control-label" for="disableHoverFocusAutoExpand">停用懸停/焦點自動展開</label>
                    </div>
                </div>
                
                <hr>
                <h5>頁尾選項</h5>
                
                <!-- 固定頁尾 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="fixedFooter">
                        <label class="custom-control-label" for="fixedFooter">固定頁尾</label>
                    </div>
                </div>
                
                <hr>
                <h5>小文字選項</h5>
                
                <!-- 主體小文字 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="textSmBody">
                        <label class="custom-control-label" for="textSmBody">主體小文字</label>
                    </div>
                </div>
                
                <!-- 導航欄小文字 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="textSmNavbar">
                        <label class="custom-control-label" for="textSmNavbar">導航欄小文字</label>
                    </div>
                </div>
                
                <!-- 品牌小文字 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="textSmBrand">
                        <label class="custom-control-label" for="textSmBrand">品牌小文字</label>
                    </div>
                </div>
                
                <!-- 側邊欄導航小文字 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="textSmSidebarNav">
                        <label class="custom-control-label" for="textSmSidebarNav">側邊欄導航小文字</label>
                    </div>
                </div>
                
                <!-- 頁尾小文字 -->
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="textSmFooter">
                        <label class="custom-control-label" for="textSmFooter">頁尾小文字</label>
                    </div>
                </div>
                
                <hr>
                <h5>導航欄變體</h5>
                
                <!-- 導航欄色彩 -->
                <div class="form-group">
                    <label>導航欄色彩</label>
                    <select class="form-control" id="navbarVariant">
                        <option value="navbar-white navbar-light">白色</option>
                        <option value="navbar-primary">主要藍色</option>
                        <option value="navbar-secondary">次要灰色</option>
                        <option value="navbar-success">成功綠色</option>
                        <option value="navbar-info">資訊青色</option>
                        <option value="navbar-warning">警告黃色</option>
                        <option value="navbar-danger">危險紅色</option>
                        <option value="navbar-dark">深色</option>
                    </select>
                </div>
                
                <hr>
                <h5>主題色彩</h5>
                
                <!-- 主題色彩 -->
                <div class="form-group">
                    <label>主題色彩</label>
                    <select class="form-control" id="themeColor">
                        <option value="primary">主要藍色</option>
                        <option value="success">成功綠色</option>
                        <option value="warning">警告黃色</option>
                        <option value="danger">危險紅色</option>
                        <option value="info">資訊青色</option>
                        <option value="secondary">次要灰色</option>
                        <option value="dark">深色</option>
                        <option value="light">淺色</option>
                    </select>
                </div>
            </div>
        </aside>
        <!-- /.control-sidebar -->

        <footer class="main-footer">
            <div class="float-right d-none d-sm-inline">
                Version 1.0.0
            </div>
            <strong>Copyright &copy; {{ date('Y') }} <a
                    href="#">{{ config('app.name', 'Laravel') }}</a>.</strong> All rights reserved.
        </footer>
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    <!-- 解決 jQuery UI tooltip 與 Bootstrap tooltip 的衝突 -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- ChartJS -->
    <script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>
    <!-- Sparkline -->
    <script src="{{ asset('plugins/sparklines/sparkline.js') }}"></script>
    <!-- JQVMap -->
    <script src="{{ asset('plugins/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{ asset('plugins/jquery-knob/jquery.knob.min.js') }}"></script>
    <!-- daterangepicker -->
    <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <!-- Summernote -->
    <script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}"></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('dist/js/adminlte.js') }}"></script>
    <!-- AdminLTE 示範用途 -->
    <script src="{{ asset('dist/js/demo.js') }}"></script>
    <!-- AdminLTE 儀表板示範（僅供示範用途） -->
    <script src="{{ asset('dist/js/pages/dashboard.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.4/dist/sweetalert2.all.min.js"></script>

    @stack('scripts')

    <script>
        $(function() {
            // 控制側邊欄功能
            
            // 深色模式切換
            $('#darkMode').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('dark-mode');
                } else {
                    $('body').removeClass('dark-mode');
                }
            });

            // 側邊欄收合切換
            $('#sidebarCollapse').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('sidebar-collapse');
                } else {
                    $('body').removeClass('sidebar-collapse');
                }
            });

            // 固定側邊欄
            $('#fixedSidebar').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('layout-fixed');
                } else {
                    $('body').removeClass('layout-fixed');
                }
            });

            // 側邊欄迷你模式
            $('#sidebarMini').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('sidebar-mini');
                } else {
                    $('body').removeClass('sidebar-mini');
                }
            });

            // 側邊欄迷你 MD
            $('#sidebarMiniMd').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('sidebar-mini-md');
                } else {
                    $('body').removeClass('sidebar-mini-md');
                }
            });

            // 側邊欄迷你 XS
            $('#sidebarMiniXs').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('sidebar-mini-xs');
                } else {
                    $('body').removeClass('sidebar-mini-xs');
                }
            });

            // 導航扁平樣式
            $('#navFlatStyle').change(function() {
                if ($(this).is(':checked')) {
                    $('.nav-sidebar').addClass('nav-flat');
                } else {
                    $('.nav-sidebar').removeClass('nav-flat');
                }
            });

            // 導航傳統樣式
            $('#navLegacyStyle').change(function() {
                if ($(this).is(':checked')) {
                    $('.nav-sidebar').addClass('nav-legacy');
                } else {
                    $('.nav-sidebar').removeClass('nav-legacy');
                }
            });

            // 導航緊湊
            $('#navCompact').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('nav-compact');
                } else {
                    $('body').removeClass('nav-compact');
                }
            });

            // 導航子項目縮排
            $('#navChildIndent').change(function() {
                if ($(this).is(':checked')) {
                    $('.nav-sidebar').addClass('nav-child-indent');
                } else {
                    $('.nav-sidebar').removeClass('nav-child-indent');
                }
            });

            // 收合時隱藏子導航
            $('#navChildHideOnCollapse').change(function() {
                if ($(this).is(':checked')) {
                    $('.nav-sidebar').addClass('nav-child-hide-on-collapse');
                } else {
                    $('.nav-sidebar').removeClass('nav-child-hide-on-collapse');
                }
            });

            // 停用懸停/焦點自動展開
            $('#disableHoverFocusAutoExpand').change(function() {
                if ($(this).is(':checked')) {
                    $('.nav-sidebar').addClass('nav-collapse-hide-child');
                } else {
                    $('.nav-sidebar').removeClass('nav-collapse-hide-child');
                }
            });

            // 固定頁首
            $('#fixedHeader').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('layout-navbar-fixed');
                } else {
                    $('body').removeClass('layout-navbar-fixed');
                }
            });

            // 下拉選單傳統偏移
            $('#dropdownLegacyOffset').change(function() {
                if ($(this).is(':checked')) {
                    $('.dropdown-menu').addClass('dropdown-menu-lg');
                } else {
                    $('.dropdown-menu').removeClass('dropdown-menu-lg');
                }
            });

            // 無邊框
            $('#noBorder').change(function() {
                if ($(this).is(':checked')) {
                    $('.main-header').addClass('border-bottom-0');
                } else {
                    $('.main-header').removeClass('border-bottom-0');
                }
            });

            // 固定頁尾
            $('#fixedFooter').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('layout-footer-fixed');
                } else {
                    $('body').removeClass('layout-footer-fixed');
                }
            });

            // 小文字選項
            $('#textSmBody').change(function() {
                if ($(this).is(':checked')) {
                    $('body').addClass('text-sm');
                } else {
                    $('body').removeClass('text-sm');
                }
            });

            $('#textSmNavbar').change(function() {
                if ($(this).is(':checked')) {
                    $('.main-header').addClass('text-sm');
                } else {
                    $('.main-header').removeClass('text-sm');
                }
            });

            $('#textSmBrand').change(function() {
                if ($(this).is(':checked')) {
                    $('.brand-link').addClass('text-sm');
                } else {
                    $('.brand-link').removeClass('text-sm');
                }
            });

            $('#textSmSidebarNav').change(function() {
                if ($(this).is(':checked')) {
                    $('.nav-sidebar').addClass('text-sm');
                } else {
                    $('.nav-sidebar').removeClass('text-sm');
                }
            });

            $('#textSmFooter').change(function() {
                if ($(this).is(':checked')) {
                    $('.main-footer').addClass('text-sm');
                } else {
                    $('.main-footer').removeClass('text-sm');
                }
            });

            // 導航欄變體
            $('#navbarVariant').change(function() {
                var variant = $(this).val();
                $('.main-header').removeClass('navbar-white navbar-light navbar-primary navbar-secondary navbar-success navbar-info navbar-warning navbar-danger navbar-dark');
                $('.main-header').addClass(variant);
            });

            // 主題色彩切換
            $('#themeColor').change(function() {
                var color = $(this).val();
                $('.main-header').removeClass('navbar-primary navbar-success navbar-warning navbar-danger navbar-info navbar-secondary navbar-dark navbar-light');
                $('.main-header').addClass('navbar-' + color);
            });
        });
    </script>
</body>

</html>
