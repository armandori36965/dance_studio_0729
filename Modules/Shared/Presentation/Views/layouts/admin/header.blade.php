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
                <a href="{{ route('contact') }}" class="nav-link">聯絡我們</a>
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
                    <span class="navbar-badge badge text-bg-danger">{{ $unreadMessages ?? 0 }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    @forelse($recentMessages ?? [] as $message)
                        <a href="#" class="dropdown-item">
                            <!--begin::Message-->
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <img src="{{ $message->user->avatar ?? asset('admin/assets/assets/img/avatar.png') }}"
                                        alt="User Avatar" class="img-size-50 rounded-circle me-3" />
                                </div>
                                <div class="flex-grow-1">
                                    <h3 class="dropdown-item-title">
                                        {{ $message->user->name }}
                                        <span class="float-end fs-7 text-{{ $message->priority_color }}">
                                            <i class="bi bi-star-fill"></i>
                                        </span>
                                    </h3>
                                    <p class="fs-7">{{ Str::limit($message->content, 30) }}</p>
                                    <p class="fs-7 text-secondary">
                                        <i class="bi bi-clock-fill me-1"></i>
                                        {{ $message->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <!--end::Message-->
                        </a>
                    @empty
                        <span class="dropdown-item">暫無新訊息</span>
                    @endforelse

                    @if (($recentMessages ?? collect())->isNotEmpty())
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('messages.index') }}" class="dropdown-item dropdown-footer">查看所有訊息</a>
                    @endif
                </div>
            </li>
            <!--end::Messages Dropdown Menu-->

            <!--begin::Notifications Dropdown Menu-->
            <li class="nav-item dropdown">
                <a class="nav-link" data-bs-toggle="dropdown" href="#">
                    <i class="bi bi-bell-fill"></i>
                    <span class="navbar-badge badge text-bg-warning">{{ $unreadNotifications ?? 0 }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <span class="dropdown-item dropdown-header">{{ $unreadNotifications ?? 0 }} 個通知</span>
                    @forelse($recentNotifications ?? [] as $notification)
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="bi bi-{{ $notification->icon }} me-2"></i> {{ $notification->title }}
                            <span
                                class="float-end text-secondary fs-7">{{ $notification->created_at->diffForHumans() }}</span>
                        </a>
                    @empty
                        <span class="dropdown-item">暫無新通知</span>
                    @endforelse

                    @if (($recentNotifications ?? collect())->isNotEmpty())
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('notifications.index') }}" class="dropdown-item dropdown-footer">查看所有通知</a>
                    @endif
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
            @auth
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="{{ auth()->user()->avatar ?? asset('admin/assets/assets/img/avatar.png') }}"
                            class="user-image rounded-circle shadow" alt="User Image" />
                        <span class="d-none d-md-inline">{{ auth()->user()->name ?? '管理員' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <!--begin::User Image-->
                        <li class="user-header text-bg-primary">
                            <img src="{{ auth()->user()->avatar ?? asset('admin/assets/assets/img/avatar.png') }}"
                                class="rounded-circle shadow" alt="User Image" />
                            <p>
                                {{ auth()->user()->name ?? '管理員' }} - {{ auth()->user()->role->name ?? '管理員' }}
                                <small>加入時間：{{ auth()->user()->created_at ? auth()->user()->created_at->format('Y年m月') : '未知' }}</small>
                            </p>
                        </li>
                        <!--end::User Image-->

                        <!--begin::Menu Body-->
                        <li class="user-body">
                            <!--begin::Row-->
                            <div class="row">
                                <div class="col-4 text-center">
                                    <a href="#">追蹤者</a>
                                </div>
                                <div class="col-4 text-center">
                                    <a href="#">銷售</a>
                                </div>
                                <div class="col-4 text-center">
                                    <a href="#">朋友</a>
                                </div>
                            </div>
                            <!--end::Row-->
                        </li>
                        <!--end::Menu Body-->

                        <!--begin::Menu Footer-->
                        <li class="user-footer">
                            <a href="#" class="btn btn-default btn-flat">個人資料</a>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-default btn-flat float-end">登出</button>
                            </form>
                        </li>
                        <!--end::Menu Footer-->
                    </ul>
                </li>
            @else
                <li class="nav-item">
                    <a href="{{ route('login') }}" class="nav-link">
                        <i class="bi bi-person-circle me-1"></i>
                        登入
                    </a>
                </li>
            @endauth
            <!--end::User Menu Dropdown-->
        </ul>
        <!--end::End Navbar Links-->
    </div>
    <!--end::Container-->
</nav>
<!--end::Header-->
