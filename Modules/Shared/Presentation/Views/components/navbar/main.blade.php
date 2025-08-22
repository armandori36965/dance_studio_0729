<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('dashboard') }}" class="nav-link">首頁</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link">聯絡我們</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        @if (auth()->check() &&
                auth()->user()->hasAnyPermission(['search.global']))
            @include('shared::components.navbar.search')
        @endif

        <!-- Messages Dropdown Menu -->
        @if (auth()->check() &&
                auth()->user()->hasAnyPermission(['messages.view', 'messages.list']))
            @include('shared::components.navbar.messages')
        @endif

        <!-- Notifications Dropdown Menu -->
        @if (auth()->check() &&
                auth()->user()->hasAnyPermission(['notifications.view', 'notifications.list']))
            @include('shared::components.navbar.notifications')
        @endif

        {{-- 全螢幕按鈕 - 所有用戶都可使用 --}}
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        {{-- 控制側邊欄按鈕 - 管理員可用 --}}
        @if (auth()->check() &&
                auth()->user()->hasAnyRole(['admin', 'super_admin']))
            <li class="nav-item">
                <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#"
                    role="button">
                    <i class="fas fa-th-large"></i>
                </a>
            </li>
        @endif

        <!-- User Dropdown Menu -->
        @if (auth()->check())
            @include('shared::components.navbar.user-menu')
        @endif
    </ul>
</nav>
<!-- /.navbar -->
