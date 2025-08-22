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

                        <!-- 用戶管理標籤頁 -->
                        <div class="tab-pane fade {{ $currentTab === 'users' ? 'show active' : '' }}" id="users-tab"
                            role="tabpanel">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="userSearch" placeholder="搜尋用戶...">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button"
                                                onclick="clearSearch()">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" id="userStatusFilter">
                                        <option value="">所有狀態</option>
                                        <option value="active">活躍</option>
                                        <option value="inactive">非活躍</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-success" onclick="showCreateUserModal()">
                                            <i class="fas fa-plus"></i> 新增用戶
                                        </button>
                                        <button type="button" class="btn btn-info" onclick="exportUsers('excel')">
                                            <i class="fas fa-file-excel"></i> 匯出 Excel
                                        </button>
                                        <button type="button" class="btn btn-warning" onclick="exportUsers('pdf')">
                                            <i class="fas fa-file-pdf"></i> 匯出 PDF
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="exportUsers('csv')">
                                            <i class="fas fa-file-csv"></i> 匯出 CSV
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- 用戶表格 -->
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>用戶名</th>
                                            <th>Email</th>
                                            <th>狀態</th>
                                            <th>角色</th>
                                            <th>註冊時間</th>
                                            <th>操作</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users ?? [] as $user)
                                            <tr>
                                                <td>{{ $user->id }}</td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    @if ($user->status === 'active')
                                                        <span class="badge badge-success">活躍</span>
                                                    @else
                                                        <span class="badge badge-secondary">非活躍</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @forelse($user->roles as $role)
                                                        <span class="badge badge-info">{{ $role->name }}</span>
                                                    @empty
                                                        <span class="text-muted">無角色</span>
                                                    @endforelse
                                                </td>
                                                <td>{{ $user->created_at ? (is_object($user->created_at) ? $user->created_at->format('Y-m-d H:i') : $user->created_at) : '未知' }}
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-info btn-sm"
                                                            onclick="showUserDetailModal({{ $user->id }})">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-warning btn-sm"
                                                            onclick="showEditUserModal({{ $user->id }})">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="deleteUser({{ $user->id }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">暫無用戶數據</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 角色管理標籤頁 -->
                        <div class="tab-pane fade {{ $currentTab === 'roles' ? 'show active' : '' }}" id="roles-tab"
                            role="tabpanel">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-success" onclick="showCreateRoleModal()">
                                        <i class="fas fa-plus"></i> 新增角色
                                    </button>
                                </div>
                            </div>

                            <!-- 角色表格 -->
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>角色名稱</th>
                                            <th>顯示名稱</th>
                                            <th>用戶數量</th>
                                            <th>權限數量</th>
                                            <th>創建時間</th>
                                            <th>操作</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($roles ?? [] as $role)
                                            <tr>
                                                <td>{{ $role->id }}</td>
                                                <td>{{ $role->name }}</td>
                                                <td>{{ $role->display_name ?? $role->name }}</td>
                                                <td>{{ $role->users_count ?? 0 }}</td>
                                                <td>{{ $role->permissions->count() }}</td>
                                                <td>{{ $role->created_at ? (is_object($role->created_at) ? $role->created_at->format('Y-m-d H:i') : $role->created_at) : '未知' }}
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-info btn-sm"
                                                            onclick="showRoleDetailModal({{ $role->id }})">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-warning btn-sm"
                                                            onclick="showEditRoleModal({{ $role->id }})">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="deleteRole({{ $role->id }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">暫無角色數據</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 權限管理標籤頁 -->
                        <div class="tab-pane fade {{ $currentTab === 'permissions' ? 'show active' : '' }}"
                            id="permissions-tab" role="tabpanel">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-success" onclick="showCreatePermissionModal()">
                                        <i class="fas fa-plus"></i> 新增權限
                                    </button>
                                </div>
                            </div>

                            <!-- 權限表格 -->
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>權限名稱</th>
                                            <th>顯示名稱</th>
                                            <th>角色數量</th>
                                            <th>創建時間</th>
                                            <th>操作</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($permissions ?? [] as $permission)
                                            <tr>
                                                <td>{{ $permission->id }}</td>
                                                <td>{{ $permission->name }}</td>
                                                <td>{{ $permission->display_name ?? $permission->name }}</td>
                                                <td>{{ $permission->roles->count() }}</td>
                                                <td>{{ $permission->created_at ? (is_object($permission->created_at) ? $permission->created_at->format('Y-m-d H:i') : $permission->created_at) : '未知' }}
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-info btn-sm"
                                                            onclick="showPermissionDetailModal({{ $permission->id }})">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-warning btn-sm"
                                                            onclick="showEditPermissionModal({{ $permission->id }})">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="deletePermission({{ $permission->id }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">暫無權限數據</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </x-adminlte-card-tabs>
                </div>
            </div>
        </div>
    </section>

    <!-- 用戶創建彈窗 -->
    <x-adminlte-modal id="createUserModal" title="新增用戶" size="lg" theme="primary" icon="fas fa-user-plus">
        <div id="createUserModalBody">
            @include('usermanagement::users.create-modal-content')
        </div>
    </x-adminlte-modal>

    <!-- 用戶編輯彈窗 -->
    <x-adminlte-modal id="editUserModal" title="編輯用戶" size="lg" theme="warning" icon="fas fa-user-edit">
        <div id="editUserModalBody">
            <!-- 動態載入內容 -->
        </div>
    </x-adminlte-modal>

    <!-- 用戶詳情彈窗 -->
    <x-adminlte-modal id="userDetailModal" title="用戶詳情" size="lg" theme="info" icon="fas fa-user">
        <div id="userDetailModalBody">
            <!-- 動態載入內容 -->
        </div>
    </x-adminlte-modal>

    <!-- 角色創建彈窗 -->
    <x-adminlte-modal id="createRoleModal" title="新增角色" size="lg" theme="primary" icon="fas fa-user-tag">
        <div id="createRoleModalBody">
            @include('usermanagement::roles.create-modal-content')
        </div>
    </x-adminlte-modal>

    <!-- 角色編輯彈窗 -->
    <x-adminlte-modal id="editRoleModal" title="編輯角色" size="lg" theme="warning" icon="fas fa-user-tag">
        <div id="editRoleModalBody">
            <!-- 動態載入內容 -->
        </div>
    </x-adminlte-modal>

    <!-- 角色詳情彈窗 -->
    <x-adminlte-modal id="roleDetailModal" title="角色詳情" size="lg" theme="info" icon="fas fa-user-tag">
        <div id="roleDetailModalBody">
            <!-- 動態載入內容 -->
        </div>
    </x-adminlte-modal>

    <!-- 權限創建彈窗 -->
    <x-adminlte-modal id="createPermissionModal" title="新增權限" size="lg" theme="primary"
        icon="fas fa-shield-alt">
        <div id="createPermissionModalBody">
            @include('usermanagement::permissions.create-modal-content')
        </div>
    </x-adminlte-modal>

    <!-- 權限編輯彈窗 -->
    <x-adminlte-modal id="editPermissionModal" title="編輯權限" size="lg" theme="warning" icon="fas fa-shield-alt">
        <div id="editPermissionModalBody">
            <!-- 動態載入內容 -->
        </div>
    </x-adminlte-modal>

    <!-- 權限詳情彈窗 -->
    <x-adminlte-modal id="permissionDetailModal" title="權限詳情" size="lg" theme="info" icon="fas fa-shield-alt">
        <div id="permissionDetailModalBody">
            <!-- 動態載入內容 -->
        </div>
    </x-adminlte-modal>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // 確保 jQuery 已載入後再執行
            console.log('jQuery 已載入，版本:', $.fn.jquery);
        });

        // 基本功能函數
        function showCreateUserModal() {
            $('#createUserModal').modal('show');
        }

        // 表單提交處理
        $(document).ready(function() {
            // 用戶創建表單
            $('#createUserForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#createUserModal').modal('hide');
                            location.reload();
                        } else {
                            alert(response.message || '創建用戶失敗');
                        }
                    },
                    error: function(xhr) {
                        let message = '創建用戶失敗';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        alert(message);
                    }
                });
            });

            // 角色創建表單
            $('#createRoleForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#createRoleModal').modal('hide');
                            location.reload();
                        } else {
                            alert(response.message || '創建角色失敗');
                        }
                    },
                    error: function(xhr) {
                        let message = '創建角色失敗';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        alert(message);
                    }
                });
            });

            // 權限創建表單
            $('#createPermissionForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#createPermissionModal').modal('hide');
                            location.reload();
                        } else {
                            alert(response.message || '創建權限失敗');
                        }
                    },
                    error: function(xhr) {
                        let message = '創建權限失敗';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        alert(message);
                    }
                });
            });
        });

        function showEditUserModal(userId) {
            $.get(`/usermanagement/users/${userId}/edit/modal`, function(response) {
                $('#editUserModalBody').html(response);
                $('#editUserModal').modal('show');
            });
        }

        function showUserDetailModal(userId) {
            $.get(`/usermanagement/users/${userId}/show/modal`, function(response) {
                $('#userDetailModalBody').html(response);
                $('#userDetailModal').modal('show');
            });
        }

        function deleteUser(userId) {
            if (confirm('確定要刪除此用戶嗎？')) {
                $.ajax({
                    url: `/usermanagement/users/${userId}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                        }
                    }
                });
            }
        }

        function exportUsers(format) {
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
        }

        function clearSearch() {
            $('#userSearch').val('');
        }

        // 角色管理函數
        function showCreateRoleModal() {
            $('#createRoleModal').modal('show');
        }

        function showEditRoleModal(roleId) {
            $.get(`/usermanagement/roles/${roleId}/edit/modal`, function(response) {
                $('#editRoleModalBody').html(response);
                $('#editRoleModal').modal('show');
            });
        }

        function showRoleDetailModal(roleId) {
            $.get(`/usermanagement/roles/${roleId}/show/modal`, function(response) {
                $('#roleDetailModalBody').html(response);
                $('#roleDetailModal').modal('show');
            });
        }

        function deleteRole(roleId) {
            if (confirm('確定要刪除此角色嗎？')) {
                $.ajax({
                    url: `/usermanagement/roles/${roleId}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                        }
                    }
                });
            }
        }

        // 權限管理函數
        function showCreatePermissionModal() {
            $('#createPermissionModal').modal('show');
        }

        function showEditPermissionModal(permissionId) {
            $.get(`/usermanagement/permissions/${permissionId}/edit/modal`, function(response) {
                $('#editPermissionModalBody').html(response);
                $('#editPermissionModal').modal('show');
            });
        }

        function showPermissionDetailModal(permissionId) {
            $.get(`/usermanagement/permissions/${permissionId}/show/modal`, function(response) {
                $('#permissionDetailModalBody').html(response);
                $('#permissionDetailModal').modal('show');
            });
        }

        function deletePermission(permissionId) {
            if (confirm('確定要刪除此權限嗎？')) {
                $.ajax({
                    url: `/usermanagement/permissions/${permissionId}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                        }
                    }
                });
            }
        }
    </script>
@endpush
