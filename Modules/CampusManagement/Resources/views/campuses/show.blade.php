@extends('shared::layouts.admin')

@section('title', '校區詳情')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>校區詳情</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('campusmanagement.campuses.index') }}">校區管理</a>
                            </li>
                            <li class="breadcrumb-item active">校區詳情</li>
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
                                <h3 class="card-title">校區資訊</h3>
                                <div class="card-tools">
                                    <a href="{{ route('campusmanagement.campuses.edit', $campus->id) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> 編輯校區
                                    </a>
                                    <a href="{{ route('campusmanagement.campuses.index') }}"
                                        class="btn btn-secondary btn-sm">
                                        <i class="fas fa-arrow-left"></i> 返回列表
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th style="width: 150px;">校區ID：</th>
                                                <td>{{ $campus->id }}</td>
                                            </tr>
                                            <tr>
                                                <th>校區名稱：</th>
                                                <td>
                                                    <strong>{{ $campus->name }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>聯絡電話：</th>
                                                <td>
                                                    <i class="fas fa-phone"></i>
                                                    <a href="tel:{{ $campus->phone }}">{{ $campus->phone }}</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>電子郵件：</th>
                                                <td>
                                                    <i class="fas fa-envelope"></i>
                                                    <a href="mailto:{{ $campus->email }}">{{ $campus->email }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th style="width: 150px;">狀態：</th>
                                                <td>
                                                    @if ($campus->status === 'active')
                                                        <span class="badge badge-success">
                                                            <i class="fas fa-check-circle"></i> 活躍
                                                        </span>
                                                    @elseif($campus->status === 'inactive')
                                                        <span class="badge badge-warning">
                                                            <i class="fas fa-pause-circle"></i> 停用
                                                        </span>
                                                    @else
                                                        <span class="badge badge-danger">
                                                            <i class="fas fa-times-circle"></i> 已刪除
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>建立時間：</th>
                                                <td>
                                                    <i class="fas fa-calendar-plus"></i>
                                                    {{ $campus->createdAt }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>最後更新：</th>
                                                <td>
                                                    <i class="fas fa-calendar-edit"></i>
                                                    {{ $campus->updatedAt }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>地址：</th>
                                                <td>
                                                    <i class="fas fa-map-marker-alt"></i>
                                                    {{ $campus->address }}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                @if ($campus->description)
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <h5><i class="fas fa-info-circle"></i> 校區描述</h5>
                                            <div class="alert alert-info">
                                                {{ $campus->description }}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <h5><i class="fas fa-cogs"></i> 操作選項</h5>
                                        <div class="btn-group">
                                            @if ($campus->status === 'active')
                                                <button type="button" class="btn btn-secondary deactivate-btn"
                                                    data-id="{{ $campus->id }}">
                                                    <i class="fas fa-pause"></i> 停用校區
                                                </button>
                                            @elseif($campus->status === 'inactive')
                                                <button type="button" class="btn btn-success activate-btn"
                                                    data-id="{{ $campus->id }}">
                                                    <i class="fas fa-play"></i> 啟用校區
                                                </button>
                                            @endif

                                            <button type="button" class="btn btn-danger delete-btn"
                                                data-id="{{ $campus->id }}">
                                                <i class="fas fa-trash"></i> 刪除校區
                                            </button>
                                        </div>
                                    </div>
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
        $(document).ready(function() {
            // 啟用校區
            $('.activate-btn').on('click', function() {
                const campusId = $(this).data('id');

                Swal.fire({
                    title: '確認啟用',
                    text: '確定要啟用這個校區嗎？',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '確定啟用',
                    cancelButtonText: '取消'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/campusmanagement/campuses/${campusId}/activate`,
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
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
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: '錯誤！',
                                        text: response.message
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: '錯誤！',
                                    text: '啟用校區時發生錯誤'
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
                    confirmButtonColor: '#ffc107',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '確定停用',
                    cancelButtonText: '取消'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/campusmanagement/campuses/${campusId}/deactivate`,
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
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
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: '錯誤！',
                                        text: response.message
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: '錯誤！',
                                    text: '停用校區時發生錯誤'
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
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '確定刪除',
                    cancelButtonText: '取消'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/campusmanagement/campuses/${campusId}`,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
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
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: '錯誤！',
                                        text: response.message
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: '錯誤！',
                                    text: '刪除校區時發生錯誤'
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
