@extends('shared::layouts.admin')

@section('title', '用戶管理')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>用戶管理</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item active">用戶管理</li>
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
                                <h3 class="card-title">用戶列表</h3>
                                <div class="card-tools">
                                    <a href="{{ route('usermanagement.users.create') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus"></i> 新增用戶
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>頭像</th>
                                                <th>姓名</th>
                                                <th>Email</th>
                                                <th>電話</th>
                                                <th>角色</th>
                                                <th>狀態</th>
                                                <th>創建時間</th>
                                                <th>操作</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($users as $user)
                                                <tr>
                                                    <td>{{ $user['id'] }}</td>
                                                    <td>
                                                        @if ($user['avatar'])
                                                            <img src="{{ $user['avatar'] }}" class="img-circle"
                                                                width="40" height="40" alt="頭像">
                                                        @else
                                                            <div class="img-circle bg-secondary d-flex align-items-center justify-content-center"
                                                                style="width: 40px; height: 40px;">
                                                                <i class="bi bi-person text-white"></i>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>{{ $user['name'] }}</td>
                                                    <td>{{ $user['email'] }}</td>
                                                    <td>{{ $user['phone'] }}</td>
                                                    <td>
                                                        <span class="badge bg-info">{{ $user['role_id'] }}</span>
                                                    </td>
                                                    <td>
                                                        @if ($user['status'] === 'active')
                                                            <span class="badge bg-success">啟用</span>
                                                        @elseif($user['status'] === 'inactive')
                                                            <span class="badge bg-warning">停用</span>
                                                        @else
                                                            <span class="badge bg-danger">已刪除</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $user['created_at'] }}</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{ route('usermanagement.users.show', $user['id']) }}"
                                                                class="btn btn-info btn-sm">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="{{ route('usermanagement.users.edit', $user['id']) }}"
                                                                class="btn btn-warning btn-sm">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-danger btn-sm"
                                                                onclick="confirmDeleteUser({{ $user['id'] }}, '{{ $user['name'] }}')">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center">暫無用戶資料</td>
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

    <!-- 刪除確認表單 -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('scripts')
    <script>
        function confirmDeleteUser(userId, userName) {
            Swal.fire({
                title: '確認刪除',
                text: `您確定要刪除用戶 "${userName}" 嗎？此操作無法復原。`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '確定刪除',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteUser(userId);
                }
            });
        }

        function deleteUser(userId) {
            const form = document.getElementById('deleteForm');
            form.action = `{{ route('usermanagement.users.index') }}/${userId}`;
            form.submit();
        }

        // 顯示成功訊息
        @if (session('success'))
            Swal.fire({
                title: '成功',
                text: '{{ session('success') }}',
                icon: 'success',
                timer: 3000
            });
        @endif

        // 顯示錯誤訊息
        @if (session('error'))
            Swal.fire({
                title: '錯誤',
                text: '{{ session('error') }}',
                icon: 'error'
            });
        @endif
    </script>
@endpush
