@extends('shared::layouts.admin')

@section('title', '校區詳情')
@section('page_title', '校區詳情')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('campusmanagement.campuses.index') }}">校區管理</a></li>
    <li class="breadcrumb-item active">校區詳情</li>
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">校區資訊</h3>
                            <div class="card-tools">
                                <a href="{{ route('campusmanagement.campuses.edit', $campus->id) }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> 編輯
                                </a>
                                <a href="{{ route('campusmanagement.campuses.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left"></i> 返回
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <th width="150">校區 ID:</th>
                                                <td>{{ $campus->id }}</td>
                                            </tr>
                                            <tr>
                                                <th>校區名稱:</th>
                                                <td>{{ $campus->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>聯絡電話:</th>
                                                <td>{{ $campus->phone }}</td>
                                            </tr>
                                            <tr>
                                                <th>電子郵件:</th>
                                                <td>{{ $campus->email }}</td>
                                            </tr>
                                            <tr>
                                                <th>地址:</th>
                                                <td>{{ $campus->address }}</td>
                                            </tr>
                                            <tr>
                                                <th>描述:</th>
                                                <td>{{ $campus->description ?: '無描述' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <th width="150">狀態:</th>
                                                <td>
                                                    @if ($campus->status === 'active')
                                                        <span class="badge badge-success">活躍</span>
                                                    @elseif($campus->status === 'inactive')
                                                        <span class="badge badge-warning">停用</span>
                                                    @else
                                                        <span class="badge badge-danger">已刪除</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>建立時間:</th>
                                                <td>{{ $campus->createdAt }}</td>
                                            </tr>
                                            <tr>
                                                <th>更新時間:</th>
                                                <td>{{ $campus->updatedAt }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('campusmanagement.campuses.edit', $campus->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> 編輯校區
                            </a>
                            <a href="{{ route('campusmanagement.campuses.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> 返回列表
                            </a>
                            @if ($campus->status === 'active')
                                <button type="button" class="btn btn-secondary deactivate-btn"
                                    data-id="{{ $campus->id }}">
                                    <i class="fas fa-pause"></i> 停用校區
                                </button>
                            @elseif($campus->status === 'inactive')
                                <button type="button" class="btn btn-success activate-btn" data-id="{{ $campus->id }}">
                                    <i class="fas fa-play"></i> 啟用校區
                                </button>
                            @endif
                            <button type="button" class="btn btn-danger delete-btn" data-id="{{ $campus->id }}">
                                <i class="fas fa-trash"></i> 刪除校區
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // 啟用校區
            $('.activate-btn').on('click', function() {
                const campusId = $(this).data('id');

                Swal.fire({
                    title: '確認啟用',
                    text: '確定要啟用這個校區嗎？',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '確定',
                    cancelButtonText: '取消'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/campusmanagement/campuses/${campusId}/activate`,
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: '成功！',
                                        text: response.message,
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then(() => {
                                        location.reload();
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: '錯誤！',
                                    text: xhr.responseJSON?.message || '發生未知錯誤'
                                });
                            }
                        });
                    }
                });
            });

            // 停用校區
            $('.deactivate-btn').on('click', function() {
                const campusId = $(this).data('id');

                Swal.fire({
                    title: '確認停用',
                    text: '確定要停用這個校區嗎？',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '確定',
                    cancelButtonText: '取消'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/campusmanagement/campuses/${campusId}/deactivate`,
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: '成功！',
                                        text: response.message,
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then(() => {
                                        location.reload();
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: '錯誤！',
                                    text: xhr.responseJSON?.message || '發生未知錯誤'
                                });
                            }
                        });
                    }
                });
            });

            // 刪除校區
            $('.delete-btn').on('click', function() {
                const campusId = $(this).data('id');

                Swal.fire({
                    title: '確認刪除',
                    text: '確定要刪除這個校區嗎？此操作無法復原！',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '確定刪除',
                    cancelButtonText: '取消',
                    confirmButtonColor: '#d33'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/campusmanagement/campuses/${campusId}`,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: '成功！',
                                        text: response.message,
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then(() => {
                                        window.location.href =
                                            '{{ route('campusmanagement.campuses.index') }}';
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: '錯誤！',
                                    text: xhr.responseJSON?.message || '發生未知錯誤'
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
