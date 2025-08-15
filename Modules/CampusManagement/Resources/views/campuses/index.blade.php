@extends('shared::layouts.admin')

@section('title', '校區管理')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>校區管理</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/">首頁</a></li>
                            <li class="breadcrumb-item active">校區管理</li>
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
                                <h3 class="card-title">校區列表</h3>
                                <div class="card-tools">
                                    <a href="{{ route('campusmanagement.campuses.create') }}"
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> 新增校區
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>名稱</th>
                                                <th>地址</th>
                                                <th>電話</th>
                                                <th>Email</th>
                                                <th>狀態</th>
                                                <th>建立時間</th>
                                                <th>操作</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($campuses as $campus)
                                                <tr>
                                                    <td>{{ $campus->id }}</td>
                                                    <td>{{ $campus->name }}</td>
                                                    <td>{{ $campus->address }}</td>
                                                    <td>{{ $campus->phone }}</td>
                                                    <td>{{ $campus->email }}</td>
                                                    <td>
                                                        @if ($campus->status === 'active')
                                                            <span class="badge badge-success">活躍</span>
                                                        @elseif($campus->status === 'inactive')
                                                            <span class="badge badge-warning">停用</span>
                                                        @else
                                                            <span class="badge badge-danger">已刪除</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $campus->createdAt }}</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{ route('campusmanagement.campuses.show', $campus->id) }}"
                                                                class="btn btn-info btn-sm">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('campusmanagement.campuses.edit', $campus->id) }}"
                                                                class="btn btn-warning btn-sm">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            @if ($campus->status === 'active')
                                                                <button type="button"
                                                                    class="btn btn-secondary btn-sm deactivate-btn"
                                                                    data-id="{{ $campus->id }}">
                                                                    <i class="fas fa-pause"></i>
                                                                </button>
                                                            @elseif($campus->status === 'inactive')
                                                                <button type="button"
                                                                    class="btn btn-success btn-sm activate-btn"
                                                                    data-id="{{ $campus->id }}">
                                                                    <i class="fas fa-play"></i>
                                                                </button>
                                                            @endif
                                                            <button type="button" class="btn btn-danger btn-sm delete-btn"
                                                                data-id="{{ $campus->id }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center">暫無校區資料</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                @if ($pagination['total_pages'] > 1)
                                    <div class="d-flex justify-content-center">
                                        <nav>
                                            <ul class="pagination">
                                                @for ($i = 1; $i <= $pagination['total_pages']; $i++)
                                                    <li class="page-item {{ $i == $pagination['page'] ? 'active' : '' }}">
                                                        <a class="page-link"
                                                            href="?page={{ $i }}">{{ $i }}</a>
                                                    </li>
                                                @endfor
                                            </ul>
                                        </nav>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // 刪除校區
                $('.delete-btn').click(function() {
                    const id = $(this).data('id');

                    Swal.fire({
                        title: '確認刪除',
                        text: '確定要刪除此校區嗎？此操作無法復原。',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: '確定刪除',
                        cancelButtonText: '取消'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: `/campusmanagement/campuses/${id}`,
                                type: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    if (response.success) {
                                        Swal.fire('成功', response.message, 'success').then(
                                            () => {
                                                location.reload();
                                            });
                                    } else {
                                        Swal.fire('錯誤', response.message, 'error');
                                    }
                                },
                                error: function() {
                                    Swal.fire('錯誤', '刪除失敗，請稍後再試', 'error');
                                }
                            });
                        }
                    });
                });

                // 啟用校區
                $('.activate-btn').click(function() {
                    const id = $(this).data('id');

                    $.ajax({
                        url: `/campusmanagement/campuses/${id}/activate`,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('成功', response.message, 'success').then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('錯誤', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('錯誤', '啟用失敗，請稍後再試', 'error');
                        }
                    });
                });

                // 停用校區
                $('.deactivate-btn').click(function() {
                    const id = $(this).data('id');

                    Swal.fire({
                        title: '確認停用',
                        text: '確定要停用此校區嗎？',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f39c12',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: '確定停用',
                        cancelButtonText: '取消'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: `/campusmanagement/campuses/${id}/deactivate`,
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    if (response.success) {
                                        Swal.fire('成功', response.message, 'success').then(
                                            () => {
                                                location.reload();
                                            });
                                    } else {
                                        Swal.fire('錯誤', response.message, 'error');
                                    }
                                },
                                error: function() {
                                    Swal.fire('錯誤', '停用失敗，請稍後再試', 'error');
                                }
                            });
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
