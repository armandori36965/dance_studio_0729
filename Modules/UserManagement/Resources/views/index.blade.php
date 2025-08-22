@extends('shared::layouts.admin')

@section('title', '用戶管理系統')
@section('page_title', '用戶管理系統')

@section('breadcrumb')
    <li class="breadcrumb-item active">用戶管理系統</li>
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid">
            @php
                // 獲取當前分頁參數，默認為 users
                $currentTab = request()->get('tab', 'users');
            @endphp

            <!-- 統計資訊面板 -->
            <div class="row mb-4">
                <div class="col-lg-3 col-6">
                    <x-adminlte-small-box color="info" icon="fa-users" title="總用戶數" value="{{ $stats['total_users'] ?? 0 }}"
                        href="#users-tab" linkText="查看詳情" />
                </div>
                <div class="col-lg-3 col-6">
                    <x-adminlte-small-box color="success" icon="fa-user-check" title="活躍用戶"
                        value="{{ $stats['active_users'] ?? 0 }}" href="#users-tab" linkText="查看詳情" />
                </div>
                <div class="col-lg-3 col-6">
                    <x-adminlte-small-box color="warning" icon="fa-user-tag" title="角色數量"
                        value="{{ $stats['total_roles'] ?? 0 }}" href="#roles-tab" linkText="查看詳情" />
                </div>
                <div class="col-lg-3 col-6">
                    <x-adminlte-small-box color="danger" icon="fa-shield-alt" title="權限數量"
                        value="{{ $stats['total_permissions'] ?? 0 }}" href="#permissions-tab" linkText="查看詳情" />
                </div>
            </div>

            <!-- 儀表板資訊區域 -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <!-- 最近用戶 -->
                    <x-adminlte-card title="最近註冊的用戶" icon="fa-clock" collapsible="true">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>用戶名</th>
                                        <th>Email</th>
                                        <th>註冊時間</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentUsers ?? [] as $user)
                                        <tr>
                                            <td>{{ $user['name'] }}</td>
                                            <td>{{ $user['email'] }}</td>
                                            <td>{{ $user['created_at'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">暫無數據</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </x-adminlte-card>
                </div>

                <div class="col-md-6">
                    <!-- 系統狀態 -->
                    <x-adminlte-card title="系統狀態" icon="fa-server" collapsible="true">
                        <x-adminlte-info-box color="info" icon="fa-server" title="系統運行狀態" value="正常" />

                        <x-adminlte-info-box color="success" icon="fa-database" title="資料庫連接" value="正常" />

                        <x-adminlte-info-box color="warning" icon="fa-clock" title="系統時間"
                            value="{{ now()->format('Y-m-d H:i:s') }}" />
                    </x-adminlte-card>
                </div>
            </div>

            <!-- 主要內容區域 -->
            <div class="row">
                <div class="col-12">
                    @php
                        $tabs = [
                            [
                                'id' => 'users',
                                'title' => '用戶管理',
                                'icon' => 'fa-users',
                                'active' => $currentTab === 'users',
                            ],
                            [
                                'id' => 'roles',
                                'title' => '角色管理',
                                'icon' => 'fa-user-tag',
                                'active' => $currentTab === 'roles',
                            ],
                            [
                                'id' => 'permissions',
                                'title' => '權限管理',
                                'icon' => 'fa-shield-alt',
                                'active' => $currentTab === 'permissions',
                            ],
                        ];
                    @endphp

                    <x-adminlte-card-tabs id="userManagementTabs" :tabs="$tabs" :activeTab="$currentTab === 'users' ? 0 : ($currentTab === 'roles' ? 1 : 2)">

                        <div class="tab-content" id="userManagementTabContent">
                            <!-- 用戶管理分頁 -->
                            <div class="tab-pane fade {{ $currentTab === 'users' ? 'show active' : '' }}" id="users"
                                role="tabpanel" aria-labelledby="users-tab">

                                <!-- 用戶管理工具欄 -->
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">用戶列表</h5>
                                    @php
                                        $actions = [
                                            [
                                                'type' => 'button',
                                                'label' => '新增用戶',
                                                'icon' => 'fa-plus',
                                                'class' => 'btn-primary btn-sm',
                                                'onclick' => 'showCreateUserModal()',
                                            ],
                                            [
                                                'type' => 'button',
                                                'label' => '批量操作',
                                                'icon' => 'fa-tasks',
                                                'class' => 'btn-success btn-sm',
                                                'id' => 'batchActionsBtn',
                                                'style' => 'display: none;',
                                                'onclick' => 'showBatchActions()',
                                            ],
                                            [
                                                'type' => 'dropdown',
                                                'label' => '匯出',
                                                'icon' => 'fa-download',
                                                'class' => 'btn-info btn-sm',
                                                'items' => [
                                                    [
                                                        'label' => '匯出 Excel',
                                                        'icon' => 'fa-file-excel',
                                                        'href' => route('usermanagement.users.export-excel'),
                                                    ],
                                                    [
                                                        'label' => '匯出 PDF',
                                                        'icon' => 'fa-file-pdf',
                                                        'href' => route('usermanagement.users.export-pdf'),
                                                    ],
                                                    [
                                                        'label' => '匯出 CSV',
                                                        'icon' => 'fa-file-csv',
                                                        'href' => route('usermanagement.users.export-csv'),
                                                    ],
                                                ],
                                            ],
                                        ];
                                    @endphp
                                    <x-adminlte-actions :actions="$actions" size="sm" />
                                </div>

                                <!-- 批量操作工具欄 -->
                                <div class="row mb-3" id="batchToolbar" style="display: none;">
                                    <div class="col-12">
                                        <x-adminlte-card type="light" bodyClass="py-2">
                                            <div class="d-flex flex-wrap align-items-center">
                                                <div class="mr-3 mb-1">
                                                    <x-adminlte-badge type="info" id="selectedCount">已選擇 0
                                                        項</x-adminlte-badge>
                                                </div>
                                                @php
                                                    $batchActions = [
                                                        [
                                                            'type' => 'button',
                                                            'label' => '批量啟用',
                                                            'icon' => 'fa-check',
                                                            'class' => 'btn-warning btn-sm',
                                                            'onclick' => 'batchUpdateStatus(\'active\')',
                                                        ],
                                                        [
                                                            'type' => 'button',
                                                            'label' => '批量停用',
                                                            'icon' => 'fa-pause',
                                                            'class' => 'btn-secondary btn-sm',
                                                            'onclick' => 'batchUpdateStatus(\'inactive\')',
                                                        ],
                                                        [
                                                            'type' => 'button',
                                                            'label' => '批量分配角色',
                                                            'icon' => 'fa-user-tag',
                                                            'class' => 'btn-info btn-sm',
                                                            'onclick' => 'showBatchRoleModal()',
                                                        ],
                                                        [
                                                            'type' => 'button',
                                                            'label' => '批量刪除',
                                                            'icon' => 'fa-trash',
                                                            'class' => 'btn-danger btn-sm',
                                                            'onclick' => 'batchDelete()',
                                                        ],
                                                        [
                                                            'type' => 'button',
                                                            'label' => '清除選擇',
                                                            'icon' => 'fa-times',
                                                            'class' => 'btn-outline-secondary btn-sm',
                                                            'onclick' => 'clearSelection()',
                                                        ],
                                                    ];
                                                @endphp
                                                <x-adminlte-actions :actions="$batchActions" size="sm" />
                                            </div>
                                        </x-adminlte-card>
                                    </div>
                                </div>

                                <!-- 用戶搜尋篩選 -->
                                <x-adminlte-card title="搜尋與篩選" icon="fa-filter" collapsible="true">
                                    @php
                                        $tools = [
                                            [
                                                'type' => 'button',
                                                'label' => '高級搜尋',
                                                'icon' => 'fa-cog',
                                                'class' => 'btn-outline-secondary btn-sm',
                                                'id' => 'toggleAdvancedSearch',
                                            ],
                                        ];
                                    @endphp
                                    <x-slot name="tools">
                                        <x-adminlte-actions :actions="$tools" size="sm" />
                                    </x-slot>

                                    <!-- 全選功能 -->
                                    <div class="row mb-3">
                                        <div class="col-12">
                                            <x-adminlte-checkbox label="全選所有用戶" name="selectAllUsers" id="selectAllUsers" />
                                        </div>
                                    </div>

                                    <!-- 基本搜尋 -->
                                    <div class="row">
                                        <div class="col-lg-6 col-md-12 mb-2">
                                            <x-adminlte-input name="userSearch" id="userSearch"
                                                placeholder="搜尋用戶姓名、Email、電話..." prependIcon="fa-search"
                                                appendIcon="fa-times" onclick="clearSearch()" />
                                        </div>
                                        <div class="col-lg-3 col-md-6 mb-2">
                                            @php
                                                $statusOptions = [
                                                    '' => '全部狀態',
                                                    'active' => '啟用',
                                                    'inactive' => '停用',
                                                    'pending' => '待審核',
                                                    'suspended' => '暫停',
                                                ];
                                            @endphp
                                            <x-adminlte-select name="userStatusFilter" id="userStatusFilter"
                                                :options="$statusOptions" />
                                        </div>
                                        <div class="col-lg-3 col-md-6 mb-2">
                                            <button type="button" class="btn btn-secondary btn-block"
                                                id="resetUserFilters">
                                                <i class="fas fa-undo"></i> <span class="d-none d-md-inline">重置篩選</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- 高級搜尋 (預設隱藏) -->
                                    <div class="row mt-3" id="advancedSearch" style="display: none;">
                                        <div class="col-lg-3 col-md-6 mb-2">
                                            <x-adminlte-select label="角色篩選" name="userRoleFilter" id="userRoleFilter"
                                                :options="['' => '全部角色'] +
                                                    ($roles ?? [])->pluck('display_name', 'name')->toArray()" />
                                        </div>
                                        <div class="col-lg-3 col-md-6 mb-2">
                                            @php
                                                $dateOptions = [
                                                    '' => '全部時間',
                                                    'today' => '今天',
                                                    'week' => '本週',
                                                    'month' => '本月',
                                                    'quarter' => '本季度',
                                                    'year' => '本年',
                                                ];
                                            @endphp
                                            <x-adminlte-select label="註冊時間" name="userDateFilter" id="userDateFilter"
                                                :options="$dateOptions" />
                                        </div>
                                        <div class="col-lg-3 col-md-6 mb-2">
                                            @php
                                                $emailOptions = [
                                                    '' => '全部',
                                                    'verified' => '已驗證',
                                                    'unverified' => '未驗證',
                                                ];
                                            @endphp
                                            <x-adminlte-select label="Email 驗證" name="userEmailVerifiedFilter"
                                                id="userEmailVerifiedFilter" :options="$emailOptions" />
                                        </div>
                                        <div class="col-lg-3 col-md-6 mb-2">
                                            @php
                                                $sortOptions = [
                                                    'created_at_desc' => '註冊時間 (新到舊)',
                                                    'created_at_asc' => '註冊時間 (舊到新)',
                                                    'name_asc' => '姓名 (A-Z)',
                                                    'name_desc' => '姓名 (Z-A)',
                                                    'email_asc' => 'Email (A-Z)',
                                                    'email_desc' => 'Email (Z-A)',
                                                ];
                                            @endphp
                                            <x-adminlte-select label="排序方式" name="userSortFilter" id="userSortFilter"
                                                :options="$sortOptions" />
                                        </div>
                                    </div>

                                    <!-- 搜尋結果統計 -->
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <x-adminlte-alert type="info" id="searchStats" style="display: none;"
                                                dismissible="false">
                                                <i class="fas fa-info-circle"></i>
                                                <span id="searchStatsText">搜尋結果統計</span>
                                            </x-adminlte-alert>
                                        </div>
                                    </div>
                                </x-adminlte-card>

                                <!-- 用戶卡片列表 -->
                                <div class="row" id="usersContainer">
                                    @forelse($users ?? [] as $user)
                                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4 user-card"
                                            data-name="{{ strtolower($user->name) }}"
                                            data-email="{{ strtolower($user->email) }}"
                                            data-phone="{{ strtolower($user->phone ?? '') }}"
                                            data-status="{{ $user->status }}"
                                            data-role="{{ $user->roles->first()->name ?? '' }}"
                                            data-created-at="{{ $user->created_at ? (is_object($user->created_at) ? $user->created_at->toISOString() : $user->created_at) : '' }}"
                                            data-email-verified="{{ $user->email_verified_at ? '1' : '0' }}">

                                            <x-adminlte-card title="{{ $user->name }}" icon="fa-user" type="outline"
                                                collapsible="true" removable="true">

                                                <div class="d-flex align-items-center mb-2">
                                                    <div class="custom-control custom-checkbox mr-2">
                                                        <input type="checkbox" class="custom-control-input user-checkbox"
                                                            id="user_{{ $user->id }}" value="{{ $user->id }}">
                                                        <label class="custom-control-label"
                                                            for="user_{{ $user->id }}"></label>
                                                    </div>
                                                    <div class="img-circle bg-secondary d-flex align-items-center justify-content-center mr-3 user-avatar"
                                                        style="width: 40px; height: 40px;"
                                                        data-user-id="{{ $user->id }}"
                                                        data-user-name="{{ $user->name }}">
                                                        <i class="fas fa-user text-white"></i>
                                                    </div>
                                                </div>

                                                <div class="user-info">
                                                    <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                                                    @if ($user->phone)
                                                        <p class="mb-1"><strong>電話:</strong> {{ $user->phone }}</p>
                                                    @endif
                                                    <p class="mb-1"><strong>狀態:</strong>
                                                        <x-adminlte-badge
                                                            type="{{ $user->status === 'active' ? 'success' : ($user->status === 'inactive' ? 'secondary' : 'warning') }}"
                                                            size="sm">
                                                            {{ $user->status === 'active' ? '啟用' : ($user->status === 'inactive' ? '停用' : '待審核') }}
                                                        </x-adminlte-badge>
                                                    </p>
                                                    <p class="mb-1"><strong>角色:</strong>
                                                        {{ $user->roles->first()->display_name ?? '無角色' }}
                                                    </p>
                                                    <p class="mb-1"><strong>註冊時間:</strong>
                                                        {{ $user->created_at ? (is_object($user->created_at) ? $user->created_at->format('Y-m-d H:i') : $user->created_at) : '未知' }}
                                                    </p>
                                                </div>

                                                <x-slot name="tools">
                                                    @php
                                                        $userActions = [
                                                            [
                                                                'type' => 'button',
                                                                'label' => '查看詳情',
                                                                'icon' => 'fa-eye',
                                                                'class' => 'btn-info btn-sm',
                                                                'onclick' => "showUserDetailModal({$user->id})",
                                                            ],
                                                            [
                                                                'type' => 'button',
                                                                'label' => '編輯',
                                                                'icon' => 'fa-edit',
                                                                'class' => 'btn-warning btn-sm',
                                                                'onclick' => "showEditUserModal({$user->id})",
                                                            ],
                                                            [
                                                                'type' => 'button',
                                                                'label' => '刪除',
                                                                'icon' => 'fa-trash',
                                                                'class' => 'btn-danger btn-sm delete-user-btn',
                                                                'data-id' => $user->id,
                                                            ],
                                                        ];
                                                    @endphp
                                                    <x-adminlte-actions :actions="$userActions" size="sm" />
                                                </x-slot>
                                            </x-adminlte-card>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <x-adminlte-alert type="info" dismissible="false">
                                                <i class="fas fa-info-circle"></i>
                                                暫無用戶數據
                                            </x-adminlte-alert>
                                        </div>
                                    @endforelse
                                </div>

                                <!-- 分頁 -->
                                @if (isset($users) && method_exists($users, 'hasPages') && $users->hasPages())
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <x-adminlte-pagination :paginator="$users" alignment="center" />
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- 角色管理分頁 -->
                            <div class="tab-pane fade {{ $currentTab === 'roles' ? 'show active' : '' }}" id="roles"
                                role="tabpanel" aria-labelledby="roles-tab">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">角色列表</h5>
                                    <button type="button" class="btn btn-primary btn-sm"
                                        onclick="showCreateRoleModal()">
                                        <i class="fas fa-plus"></i> 新增角色
                                    </button>
                                </div>

                                <div class="row">
                                    @forelse($roles ?? [] as $role)
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-4">
                                            <x-adminlte-card title="{{ $role->display_name }}" icon="fa-user-tag"
                                                type="outline" collapsible="true" removable="true">

                                                <div class="role-info">
                                                    <p class="mb-1"><strong>名稱:</strong> {{ $role->name }}</p>
                                                    <p class="mb-1"><strong>描述:</strong>
                                                        {{ $role->description ?? '無描述' }}</p>
                                                    <p class="mb-1"><strong>權限數量:</strong>
                                                        {{ $role->permissions->count() }}</p>
                                                    <p class="mb-1"><strong>用戶數量:</strong> {{ $role->users->count() }}
                                                    </p>
                                                    <p class="mb-1"><strong>創建時間:</strong>
                                                        {{ $role->created_at ? (is_object($role->created_at) ? $role->created_at->format('Y-m-d H:i') : $role->created_at) : '未知' }}
                                                    </p>
                                                </div>

                                                <x-slot name="tools">
                                                    @php
                                                        $roleActions = [
                                                            [
                                                                'type' => 'button',
                                                                'label' => '查看詳情',
                                                                'icon' => 'fa-eye',
                                                                'class' => 'btn-info btn-sm',
                                                                'onclick' => "showRoleDetailModal({$role->id})",
                                                            ],
                                                            [
                                                                'type' => 'button',
                                                                'label' => '編輯',
                                                                'icon' => 'fa-edit',
                                                                'class' => 'btn-warning btn-sm',
                                                                'onclick' => "showEditRoleModal({$role->id})",
                                                            ],
                                                            [
                                                                'type' => 'button',
                                                                'label' => '刪除',
                                                                'icon' => 'fa-trash',
                                                                'class' => 'btn-danger btn-sm delete-role-btn',
                                                                'data-id' => $role->id,
                                                            ],
                                                        ];
                                                    @endphp
                                                    <x-adminlte-actions :actions="$roleActions" size="sm" />
                                                </x-slot>
                                            </x-adminlte-card>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <x-adminlte-alert type="info" dismissible="false">
                                                <i class="fas fa-info-circle"></i>
                                                暫無角色數據
                                            </x-adminlte-alert>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- 權限管理分頁 -->
                            <div class="tab-pane fade {{ $currentTab === 'permissions' ? 'show active' : '' }}"
                                id="permissions" role="tabpanel" aria-labelledby="permissions-tab">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">權限列表</h5>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            onclick="showCreatePermissionModal()">
                                            <i class="fas fa-plus"></i> 新增權限
                                        </button>
                                        <button type="button" class="btn btn-success btn-sm"
                                            onclick="showBatchCreatePermissionModal()">
                                            <i class="fas fa-layer-group"></i> 批量創建
                                        </button>
                                    </div>
                                </div>

                                <div class="row">
                                    @forelse($permissions ?? [] as $permission)
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-4">
                                            <x-adminlte-card title="{{ $permission->display_name }}" icon="fa-shield-alt"
                                                type="outline" collapsible="true" removable="true">

                                                <div class="permission-info">
                                                    <p class="mb-1"><strong>名稱:</strong> {{ $permission->name }}</p>
                                                    <p class="mb-1"><strong>描述:</strong>
                                                        {{ $permission->description ?? '無描述' }}</p>
                                                    <p class="mb-1"><strong>模組:</strong>
                                                        {{ $permission->module ?? '通用' }}</p>
                                                    <p class="mb-1"><strong>角色數量:</strong>
                                                        {{ $permission->roles->count() }}</p>
                                                    <p class="mb-1"><strong>創建時間:</strong>
                                                        {{ $permission->created_at ? (is_object($permission->created_at) ? $permission->created_at->format('Y-m-d H:i') : $permission->created_at) : '未知' }}
                                                    </p>
                                                </div>

                                                <x-slot name="tools">
                                                    @php
                                                        $permissionActions = [
                                                            [
                                                                'type' => 'button',
                                                                'label' => '查看詳情',
                                                                'icon' => 'fa-eye',
                                                                'class' => 'btn-info btn-sm',
                                                                'onclick' => "showPermissionDetailModal({$permission->id})",
                                                            ],
                                                            [
                                                                'type' => 'button',
                                                                'label' => '編輯',
                                                                'icon' => 'fa-edit',
                                                                'class' => 'btn-warning btn-sm',
                                                                'onclick' => "showEditPermissionModal({$permission->id})",
                                                            ],
                                                            [
                                                                'type' => 'button',
                                                                'label' => '刪除',
                                                                'icon' => 'fa-trash',
                                                                'class' => 'btn-danger btn-sm delete-permission-btn',
                                                                'data-id' => $permission->id,
                                                            ],
                                                        ];
                                                    @endphp
                                                    <x-adminlte-actions :actions="$permissionActions" size="sm" />
                                                </x-slot>
                                            </x-adminlte-card>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <x-adminlte-alert type="info" dismissible="false">
                                                <i class="fas fa-info-circle"></i>
                                                暫無權限數據
                                            </x-adminlte-alert>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </x-adminlte-card-tabs>
                </div>
            </div>
        </div>
    </section>

    <!-- 用戶創建彈窗 -->
    <x-adminlte-modal id="createUserModal" title="新增用戶" size="modal-lg">
        <form id="createUserForm" method="POST" action="{{ route('usermanagement.users.store-modal') }}">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-input label="用戶名稱" name="name" required="true" prependIcon="fa-user" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-input label="Email" name="email" type="email" required="true"
                        prependIcon="fa-envelope" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-input label="密碼" name="password" type="password" required="true"
                        prependIcon="fa-lock" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-input label="確認密碼" name="password_confirmation" type="password" required="true"
                        prependIcon="fa-lock" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-input label="電話" name="phone" prependIcon="fa-phone" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-select label="狀態" name="status" :options="[
                        'active' => '啟用',
                        'inactive' => '停用',
                        'pending' => '待審核',
                    ]" />
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <x-adminlte-select label="角色" name="roles[]" :options="$roles->pluck('display_name', 'id')->toArray()" multiple="true"
                        select2="true" />
                </div>
            </div>
        </form>
        <x-slot name="footerSlot">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">取消</button>
            <button type="submit" form="createUserForm" class="btn btn-primary">創建用戶</button>
        </x-slot>
    </x-adminlte-modal>

    <!-- 用戶編輯彈窗 -->
    <x-adminlte-modal id="editUserModal" title="編輯用戶" size="modal-lg">
        <div id="editUserModalBody">
            <!-- 動態載入編輯表單 -->
        </div>
    </x-adminlte-modal>

    <!-- 用戶詳情彈窗 -->
    <x-adminlte-modal id="userDetailModal" title="用戶詳情" size="modal-lg">
        <div id="userDetailModalBody">
            <!-- 動態載入用戶詳情 -->
        </div>
    </x-adminlte-modal>

    <!-- 批量角色分配彈窗 -->
    <x-adminlte-modal id="batchRoleModal" title="批量分配角色" size="modal-md">
        <form id="batchRoleForm" method="POST" action="{{ route('usermanagement.users.batch-role') }}">
            @csrf
            <input type="hidden" name="user_ids" id="batchUserIds">
            <x-adminlte-select label="選擇角色" name="role_id" :options="$roles->pluck('display_name', 'id')->toArray()" required="true" />
        </form>
        <x-slot name="footerSlot">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">取消</button>
            <button type="submit" form="batchRoleForm" class="btn btn-primary">分配角色</button>
        </x-slot>
    </x-adminlte-modal>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // 初始化 AdminLTE 標準組件
            initAdminLTEComponents();

            // 初始化事件監聽
            initEventListeners();
        });

        // 初始化 AdminLTE 標準組件
        function initAdminLTEComponents() {
            // 初始化卡片工具
            $('[data-card-widget="collapse"]').CardWidget('collapse');
            $('[data-card-widget="remove"]').CardWidget('remove');
            $('[data-card-widget="maximize"]').CardWidget('maximize');

            // 初始化樹狀選單
            $('[data-widget="treeview"]').Treeview('init');

            // 初始化推送選單
            $('[data-widget="pushmenu"]').PushMenu();

            // 初始化側邊欄搜尋
            $('[data-widget="sidebar-search"]').SidebarSearch();

            // 初始化導航欄搜尋
            $('[data-widget="navbar-search"]').NavbarSearch();
        }

        // 初始化事件監聽
        function initEventListeners() {
            // 搜尋功能
            $('#userSearch').on('keyup', function() {
                const searchTerm = $(this).val().toLowerCase();
                filterUserCards(searchTerm);
            });

            // 狀態篩選
            $('#userStatusFilter').on('change', function() {
                const status = $(this).val();
                filterUserCardsByStatus(status);
            });

            // 重置篩選
            $('#resetUserFilters').on('click', function() {
                resetFilters();
            });

            // 全選功能
            $('#selectAllUsers').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('.user-checkbox').prop('checked', isChecked);
                updateBatchActions();
            });

            // 個別選擇
            $('.user-checkbox').on('change', function() {
                updateBatchActions();
            });

            // 刪除按鈕事件 - 使用 AdminLTE Toasts
            $('.delete-user-btn, .delete-role-btn, .delete-permission-btn').on('click', function() {
                const type = $(this).hasClass('delete-user-btn') ? 'user' :
                    $(this).hasClass('delete-role-btn') ? 'role' : 'permission';
                const id = $(this).data('id');
                const name = $(this).closest('.card').find('.card-title').text().trim();

                showDeleteConfirmation(type, id, name);
            });

            // 高級搜尋切換
            $('#toggleAdvancedSearch').on('click', function() {
                $('#advancedSearch').toggle();
            });
        }

        // 篩選用戶卡片
        function filterUserCards(searchTerm) {
            $('.user-card').each(function() {
                const card = $(this);
                const name = card.data('name');
                const email = card.data('email');
                const phone = card.data('phone');

                if (name.includes(searchTerm) || email.includes(searchTerm) || phone.includes(searchTerm)) {
                    card.show();
                } else {
                    card.hide();
                }
            });
        }

        // 按狀態篩選用戶卡片
        function filterUserCardsByStatus(status) {
            $('.user-card').each(function() {
                const card = $(this);
                const cardStatus = card.data('status');

                if (status === '' || cardStatus === status) {
                    card.show();
                } else {
                    card.hide();
                }
            });
        }

        // 重置篩選
        function resetFilters() {
            $('#userSearch').val('');
            $('#userStatusFilter').val('');
            $('.user-card').show();
        }

        // 更新批量操作
        function updateBatchActions() {
            const checkedCount = $('.user-checkbox:checked').length;
            if (checkedCount > 0) {
                $('#batchActionsBtn').show();
                $('#batchToolbar').show();
                $('#selectedCount').text(`已選擇 ${checkedCount} 項`);
            } else {
                $('#batchActionsBtn').hide();
                $('#batchToolbar').hide();
            }
        }

        // 顯示刪除確認 - 使用 AdminLTE Toasts
        function showDeleteConfirmation(type, id, name) {
            const title = `確認刪除${type === 'user' ? '用戶' : type === 'role' ? '角色' : '權限'}`;
            const text = `確定要刪除「${name}」嗎？此操作無法復原！`;

            // 使用 AdminLTE Toasts 顯示確認對話框
            $(document).Toasts('create', {
                title: title,
                body: `
                    <div class="text-center">
                        <p>${text}</p>
                        <div class="btn-group">
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('${type}', ${id})">
                                <i class="fas fa-trash"></i> 確定刪除
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="closeToast()">
                                <i class="fas fa-times"></i> 取消
                            </button>
                        </div>
                    </div>
                `,
                class: 'bg-danger',
                autohide: false,
                close: false
            });
        }

        // 確認刪除
        function confirmDelete(type, id) {
            const url = `/usermanagement/${type}s/${id}`;

            $.ajax({
                url: url,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        // 使用 AdminLTE Toasts 顯示成功訊息
                        $(document).Toasts('create', {
                            title: '成功！',
                            body: response.message,
                            class: 'bg-success',
                            autohide: true,
                            delay: 2000
                        });

                        // 重新載入頁面
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    }
                },
                error: function(xhr) {
                    // 使用 AdminLTE Toasts 顯示錯誤訊息
                    $(document).Toasts('create', {
                        title: '錯誤！',
                        body: xhr.responseJSON?.message || '發生未知錯誤',
                        class: 'bg-danger',
                        autohide: true,
                        delay: 3000
                    });
                }
            });
        }

        // 關閉 Toast
        function closeToast() {
            $('.toast').toast('hide');
        }

        // 批量操作函數
        window.batchUpdateStatus = function(status) {
            const selectedIds = $('.user-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedIds.length === 0) {
                $(document).Toasts('create', {
                    title: '警告',
                    body: '請先選擇要操作的用戶',
                    class: 'bg-warning',
                    autohide: true,
                    delay: 3000
                });
                return;
            }

            // 使用 AdminLTE Toasts 顯示確認對話框
            $(document).Toasts('create', {
                title: '確認操作',
                body: `
                    <div class="text-center">
                        <p>確定要${status === 'active' ? '啟用' : '停用'}選中的 ${selectedIds.length} 個用戶嗎？</p>
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary btn-sm" onclick="executeBatchStatus('${status}', [${selectedIds}])">
                                <i class="fas fa-check"></i> 確定
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="closeToast()">
                                <i class="fas fa-times"></i> 取消
                            </button>
                        </div>
                    </div>
                `,
                class: 'bg-info',
                autohide: false,
                close: false
            });
        };

        // 執行批量狀態更新
        function executeBatchStatus(status, selectedIds) {
            $.ajax({
                url: '{{ route('usermanagement.users.batch-status') }}',
                method: 'POST',
                data: {
                    user_ids: selectedIds,
                    status: status,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        $(document).Toasts('create', {
                            title: '成功！',
                            body: response.message,
                            class: 'bg-success',
                            autohide: true,
                            delay: 2000
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    }
                },
                error: function(xhr) {
                    $(document).Toasts('create', {
                        title: '錯誤！',
                        body: xhr.responseJSON?.message || '發生未知錯誤',
                        class: 'bg-danger',
                        autohide: true,
                        delay: 3000
                    });
                }
            });
        }

        // 清除選擇
        window.clearSelection = function() {
            $('.user-checkbox').prop('checked', false);
            $('#selectAllUsers').prop('checked', false);
            updateBatchActions();
        };

        // 匯出功能
        window.exportUsers = function(format) {
            const searchTerm = $('#userSearch').val();
            const status = $('#userStatusFilter').val();

            let url = '';
            switch (format) {
                case 'excel':
                    url = '{{ route('usermanagement.users.export-excel') }}';
                    break;
                case 'pdf':
                    url = '{{ route('usermanagement.users.export-pdf') }}';
                    break;
                case 'csv':
                    url = '{{ route('usermanagement.users.export-csv') }}';
                    break;
            }

            if (searchTerm || status) {
                url += '?' + $.param({
                    search: searchTerm,
                    status: status
                });
            }

            window.open(url, '_blank');
        };

        // 顯示彈窗函數
        window.showCreateUserModal = function() {
            $('#createUserModal').modal('show');
        };

        window.showEditUserModal = function(userId) {
            $.get(`/usermanagement/users/${userId}/edit/modal`, function(response) {
                $('#editUserModalBody').html(response);
                $('#editUserModal').modal('show');
            });
        };

        window.showUserDetailModal = function(userId) {
            $.get(`/usermanagement/users/${userId}/show/modal`, function(response) {
                $('#userDetailModalBody').html(response);
                $('#userDetailModal').modal('show');
            });
        };

        // 清除搜尋
        window.clearSearch = function() {
            $('#userSearch').val('');
            filterUserCards('');
        };
    </script>
@endsection
