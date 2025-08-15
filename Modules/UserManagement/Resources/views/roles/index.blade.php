@extends('shared::layouts.admin')

@section('title', '角色管理')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>角色管理</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item active">角色管理</li>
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
                                <h3 class="card-title">角色列表</h3>
                                <div class="card-tools">
                                    <a href="{{ route('usermanagement.roles.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> 新增角色
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>角色名稱</th>
                                                <th>顯示名稱</th>
                                                <th>描述</th>
                                                <th>權限數量</th>
                                                <th>用戶數量</th>
                                                <th>創建時間</th>
                                                <th>操作</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($roles as $role)
                                                <tr>
                                                    <td>{{ $role->id }}</td>
                                                    <td>
                                                        <span class="badge badge-primary">{{ $role->name }}</span>
                                                    </td>
                                                    <td>{{ $role->display_name }}</td>
                                                    <td>{{ $role->description ?: '無描述' }}</td>
                                                    <td>
                                                        <span
                                                            class="badge badge-info">{{ $role->permissions->count() }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-success">{{ $role->users_count }}</span>
                                                    </td>
                                                    <td>{{ $role->created_at->format('Y-m-d H:i') }}</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{ route('usermanagement.roles.show', $role->id) }}"
                                                                class="btn btn-info btn-sm">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('usermanagement.roles.edit', $role->id) }}"
                                                                class="btn btn-warning btn-sm">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            @if ($role->users_count == 0)
                                                                <button type="button" class="btn btn-danger btn-sm"
                                                                    onclick="confirmDeleteRole({{ $role->id }}, '{{ $role->name }}')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @else
                                                                <button type="button" class="btn btn-danger btn-sm"
                                                                    disabled title="無法刪除：仍有用戶使用此角色">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center">暫無角色資料</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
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
        function confirmDeleteRole(roleId, roleName) {
            Swal.fire({
                title: '確認刪除',
                text: `確定要刪除角色「${roleName}」嗎？此操作無法復原。`,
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
                    form.action = `{{ route('usermanagement.roles.index') }}/${roleId}`;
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
