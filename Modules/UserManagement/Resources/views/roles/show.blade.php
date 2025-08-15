@extends('shared::layouts.admin')

@section('title', '角色詳情')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>角色詳情</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('usermanagement.roles.index') }}">角色管理</a></li>
                            <li class="breadcrumb-item active">角色詳情</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">角色資訊</h3>
                                <div class="card-tools">
                                    <a href="{{ route('usermanagement.roles.edit', $role->id) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> 編輯角色
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th style="width: 150px;">角色名稱：</th>
                                                <td><span class="badge badge-primary">{{ $role->name }}</span></td>
                                            </tr>
                                            <tr>
                                                <th>顯示名稱：</th>
                                                <td>{{ $role->display_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>描述：</th>
                                                <td>{{ $role->description ?: '無描述' }}</td>
                                            </tr>
                                            <tr>
                                                <th>創建時間：</th>
                                                <td>{{ $role->created_at->format('Y-m-d H:i:s') }}</td>
                                            </tr>
                                            <tr>
                                                <th>更新時間：</th>
                                                <td>{{ $role->updated_at->format('Y-m-d H:i:s') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">用戶數量</span>
                                                <span class="info-box-number">{{ $role->users->count() }}</span>
                                            </div>
                                        </div>
                                        <div class="info-box">
                                            <span class="info-box-icon bg-success"><i class="fas fa-shield-alt"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">權限數量</span>
                                                <span class="info-box-number">{{ $role->permissions->count() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">權限列表</h3>
                            </div>
                            <div class="card-body">
                                @if ($role->permissions->count() > 0)
                                    <div class="row">
                                        @foreach ($role->permissions->groupBy('module') as $module => $permissions)
                                            <div class="col-md-6">
                                                <h5>{{ ucfirst($module) }} 模組</h5>
                                                <ul class="list-group list-group-flush">
                                                    @foreach ($permissions as $permission)
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            {{ $permission->display_name ?: $permission->name }}
                                                            <span
                                                                class="badge badge-primary badge-pill">{{ $permission->name }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted">
                                        <i class="fas fa-info-circle fa-3x mb-3"></i>
                                        <p>此角色尚未分配任何權限</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">使用此角色的用戶</h3>
                            </div>
                            <div class="card-body">
                                @if ($role->users->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>用戶</th>
                                                    <th>狀態</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($role->users as $user)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                @if ($user->avatar)
                                                                    <img src="{{ $user->avatar }}" class="img-circle mr-2"
                                                                        width="30" height="30" alt="頭像">
                                                                @else
                                                                    <div class="img-circle bg-secondary d-flex align-items-center justify-content-center mr-2"
                                                                        style="width: 30px; height: 30px;">
                                                                        <i class="fas fa-user text-white"></i>
                                                                    </div>
                                                                @endif
                                                                <div>
                                                                    <div>{{ $user->name }}</div>
                                                                    <small class="text-muted">{{ $user->email }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if ($user->status === 'active')
                                                                <span class="badge badge-success">啟用</span>
                                                            @elseif($user->status === 'inactive')
                                                                <span class="badge badge-warning">停用</span>
                                                            @else
                                                                <span class="badge badge-danger">已刪除</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center text-muted">
                                        <i class="fas fa-user-slash fa-3x mb-3"></i>
                                        <p>暫無用戶使用此角色</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
