@extends('shared::layouts.admin')

@section('title', '舞蹈工作室管理系統')

@section('content')
    <div class="content-wrapper">
        <!-- 內容標題 -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>歡迎來到舞蹈工作室管理系統</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item active">儀表板</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- 主要內容 -->
        <section class="content">
            <div class="container-fluid">
                <!-- 統計卡片 -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $userCount ?? 0 }}</h3>
                                <p>總用戶數</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                查看詳情 <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $courseCount ?? 0 }}</h3>
                                <p>課程數量</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                查看詳情 <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $campusCount ?? 0 }}</h3>
                                <p>校區數量</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                查看詳情 <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $attendanceCount ?? 0 }}</h3>
                                <p>今日出勤</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                查看詳情 <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 功能模組 -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">快速功能</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <a href="#" class="btn btn-primary btn-block mb-2">
                                            <i class="fas fa-user-plus"></i> 新增用戶
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="btn btn-success btn-block mb-2">
                                            <i class="fas fa-plus"></i> 新增課程
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="btn btn-warning btn-block mb-2">
                                            <i class="fas fa-building"></i> 新增校區
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="btn btn-info btn-block mb-2">
                                            <i class="fas fa-clock"></i> 記錄出勤
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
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

                <!-- 最近活動 -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">最近活動</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>時間</th>
                                                <th>活動</th>
                                                <th>用戶</th>
                                                <th>狀態</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>{{ now()->format('Y-m-d H:i:s') }}</td>
                                                <td>系統啟動</td>
                                                <td>系統</td>
                                                <td><span class="badge badge-success">成功</span></td>
                                            </tr>
                                            <tr>
                                                <td>{{ now()->subMinutes(5)->format('Y-m-d H:i:s') }}</td>
                                                <td>用戶登入</td>
                                                <td>{{ auth()->user()->name ?? '未知用戶' }}</td>
                                                <td><span class="badge badge-info">完成</span></td>
                                            </tr>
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

@push('scripts')
    <script>
        $(document).ready(function() {
            // 更新系統時間
            setInterval(function() {
                var now = new Date();
                var timeString = now.getFullYear() + '-' +
                    String(now.getMonth() + 1).padStart(2, '0') + '-' +
                    String(now.getDate()).padStart(2, '0') + ' ' +
                    String(now.getHours()).padStart(2, '0') + ':' +
                    String(now.getMinutes()).padStart(2, '0') + ':' +
                    String(now.getSeconds()).padStart(2, '0');
                $('.info-box-number').last().text(timeString);
            }, 1000);
        });
    </script>
@endpush
