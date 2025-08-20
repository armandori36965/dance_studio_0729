@extends('shared::layouts.admin')

@section('title', '用戶管理儀表板')

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <!-- 用戶統計 -->
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $userCount ?? 0 }}</h3>
                    <p>總用戶數</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('usermanagement.users.index') }}" class="small-box-footer">
                    查看詳情 <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <!-- 角色統計 -->
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $roleCount ?? 0 }}</h3>
                    <p>角色數量</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-tag"></i>
                </div>
                <a href="{{ route('usermanagement.roles.index') }}" class="small-box-footer">
                    查看詳情 <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <!-- 權限統計 -->
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $permissionCount ?? 0 }}</h3>
                    <p>權限數量</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <a href="{{ route('usermanagement.permissions.index') }}" class="small-box-footer">
                    查看詳情 <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <!-- 活躍用戶 -->
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $activeUserCount ?? 0 }}</h3>
                    <p>活躍用戶</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <a href="{{ route('usermanagement.users.index') }}" class="small-box-footer">
                    查看詳情 <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <!-- 最近用戶 -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">最近註冊的用戶</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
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
                                        <td colspan="3" class="text-center">暫無數據</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <!-- 系統狀態 -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">系統狀態</h3>
                </div>
                <div class="card-body">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="fas fa-server"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">系統運行狀態</span>
                            <span class="info-box-number">正常</span>
                        </div>
                    </div>

                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="fas fa-database"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">資料庫連接</span>
                            <span class="info-box-number">正常</span>
                        </div>
                    </div>

                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">系統時間</span>
                            <span class="info-box-number">{{ now()->format('Y-m-d H:i:s') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
