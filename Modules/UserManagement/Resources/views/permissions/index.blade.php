@extends('shared::layouts.admin')

@section('title', '權限管理')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>權限管理</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item active">權限管理</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">權限列表</h3>
                                <div class="card-tools">
                                    <a href="{{ route('usermanagement.permissions.create') }}"
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> 新增權限
                                    </a>
                                    <a href="{{ route('usermanagement.permissions.batch-create') }}"
                                        class="btn btn-success btn-sm">
                                        <i class="fas fa-layer-group"></i> 批量創建
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                @foreach ($permissions as $module => $modulePermissions)
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title">{{ ucfirst($module) }} 模組</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>ID</th>
                                                            <th>權限名稱</th>
                                                            <th>顯示名稱</th>
                                                            <th>描述</th>
                                                            <th>角色數量</th>
                                                            <th>用戶數量</th>
                                                            <th>創建時間</th>
                                                            <th>操作</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($modulePermissions as $permission)
                                                            <tr>
                                                                <td>{{ $permission->id }}</td>
                                                                <td>
                                                                    <span
                                                                        class="badge badge-primary">{{ $permission->name }}</span>
                                                                </td>
                                                                <td>{{ $permission->display_name ?: $permission->name }}
                                                                </td>
                                                                <td>{{ $permission->description ?: '無描述' }}</td>
                                                                <td>
                                                                    <span
                                                                        class="badge badge-info">{{ $permission->roles_count }}</span>
                                                                </td>
                                                                <td>
                                                                    <span
                                                                        class="badge badge-success">{{ $permission->users_count }}</span>
                                                                </td>
                                                                <td>{{ $permission->created_at->format('Y-m-d H:i') }}</td>
                                                                <td>
                                                                    <div class="btn-group">
                                                                        <a href="{{ route('usermanagement.permissions.show', $permission->id) }}"
                                                                            class="btn btn-info btn-sm">
                                                                            <i class="fas fa-eye"></i>
                                                                        </a>
                                                                        <a href="{{ route('usermanagement.permissions.edit', $permission->id) }}"
                                                                            class="btn btn-warning btn-sm">
                                                                            <i class="fas fa-edit"></i>
                                                                        </a>
                                                                        @if ($permission->roles_count == 0 && $permission->users_count == 0)
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm"
                                                                                onclick="confirmDeletePermission({{ $permission->id }}, '{{ $permission->name }}')">
                                                                                <i class="fas fa-trash"></i>
                                                                            </button>
                                                                        @else
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm" disabled
                                                                                title="無法刪除：仍有角色或用戶使用此權限">
                                                                                <i class="fas fa-trash"></i>
                                                                            </button>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('scripts')
    <script>
        function confirmDeletePermission(permissionId, permissionName) {
            Swal.fire({
                title: '確認刪除',
                text: `確定要刪除權限「${permissionName}」嗎？此操作無法復原。`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '確定刪除',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `{{ route('usermanagement.permissions.index') }}/${permissionId}`;
                    form.innerHTML = `
                @csrf
                @method('DELETE')
            `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endsection
