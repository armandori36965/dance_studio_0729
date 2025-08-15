@extends('shared::layouts.admin')

@section('title', '用戶詳情')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>用戶詳情</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('usermanagement.users.index') }}">用戶管理</a></li>
                            <li class="breadcrumb-item active">用戶詳情</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">用戶資訊</h3>
                                <div class="card-tools">
                                    <a href="{{ route('usermanagement.users.edit', $user['id']) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> 編輯
                                    </a>
                                    <a href="{{ route('usermanagement.users.index') }}" class="btn btn-secondary btn-sm">
                                        <i class="bi bi-arrow-left"></i> 返回
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 text-center">
                                        @if ($user['avatar'])
                                            <img src="{{ $user['avatar'] }}" class="img-circle" width="150"
                                                height="150" alt="頭像">
                                        @else
                                            <div class="img-circle bg-secondary d-flex align-items-center justify-content-center mx-auto"
                                                style="width: 150px; height: 150px;">
                                                <i class="bi bi-person text-white" style="font-size: 4rem;"></i>
                                            </div>
                                        @endif
                                        <h4 class="mt-3">{{ $user['name'] }}</h4>
                                        <p class="text-muted">{{ $user['email'] }}</p>
                                    </div>
                                    <div class="col-md-9">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="150">用戶 ID:</th>
                                                <td>{{ $user['id'] }}</td>
                                            </tr>
                                            <tr>
                                                <th>姓名:</th>
                                                <td>{{ $user['name'] }}</td>
                                            </tr>
                                            <tr>
                                                <th>Email:</th>
                                                <td>{{ $user['email'] }}</td>
                                            </tr>
                                            <tr>
                                                <th>電話:</th>
                                                <td>{{ $user['phone'] }}</td>
                                            </tr>
                                            <tr>
                                                <th>角色:</th>
                                                <td>
                                                    <span class="badge bg-info">{{ $user['role_id'] }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>狀態:</th>
                                                <td>
                                                    @if ($user['status'] === 'active')
                                                        <span class="badge bg-success">啟用</span>
                                                    @elseif($user['status'] === 'inactive')
                                                        <span class="badge bg-warning">停用</span>
                                                    @else
                                                        <span class="badge bg-danger">已刪除</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Email 驗證:</th>
                                                <td>
                                                    @if ($user['email_verified_at'])
                                                        <span class="badge bg-success">已驗證</span>
                                                        <small
                                                            class="text-muted">({{ $user['email_verified_at'] }})</small>
                                                    @else
                                                        <span class="badge bg-warning">未驗證</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>最後登入:</th>
                                                <td>
                                                    @if ($user['last_login_at'])
                                                        {{ $user['last_login_at'] }}
                                                    @else
                                                        <span class="text-muted">從未登入</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>創建時間:</th>
                                                <td>{{ $user['created_at'] }}</td>
                                            </tr>
                                            <tr>
                                                <th>更新時間:</th>
                                                <td>{{ $user['updated_at'] }}</td>
                                            </tr>
                                        </table>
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
