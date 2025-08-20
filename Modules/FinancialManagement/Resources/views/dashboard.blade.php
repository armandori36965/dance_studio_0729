@extends('shared::layouts.admin')

@section('title', '財務管理儀表板')

@section('content')
    <div class="content-wrapper">
        <!-- 內容標題 -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>財務管理儀表板</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item active">財務管理</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- 主要內容 -->
        <section class="content">
            <div class="container-fluid">
                <!-- 財務統計卡片 -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ number_format($totalRevenue ?? 0) }}</h3>
                                <p>總營收 (TWD)</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                查看詳情 <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ number_format($monthlyRevenue ?? 0) }}</h3>
                                <p>本月營收 (TWD)</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                查看詳情 <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $pendingPayments ?? 0 }}</h3>
                                <p>待處理付款</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                查看詳情 <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $overduePayments ?? 0 }}</h3>
                                <p>逾期付款</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <a href="#" class="small-box-footer">
                                查看詳情 <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 財務圖表 -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">營收趨勢圖</h3>
                            </div>
                            <div class="card-body">
                                <canvas id="revenueChart" style="height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">付款方式分布</h3>
                            </div>
                            <div class="card-body">
                                <canvas id="paymentMethodChart" style="height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 最近付款記錄 -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">最近付款記錄</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>付款編號</th>
                                                <th>付款人</th>
                                                <th>課程</th>
                                                <th>金額</th>
                                                <th>付款方式</th>
                                                <th>狀態</th>
                                                <th>付款時間</th>
                                                <th>操作</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>PAY-001</td>
                                                <td>張小明</td>
                                                <td>基礎舞蹈課程</td>
                                                <td>NT$ 3,000</td>
                                                <td>信用卡</td>
                                                <td><span class="badge badge-success">已付款</span></td>
                                                <td>2024-01-15 14:30</td>
                                                <td>
                                                    <a href="#" class="btn btn-sm btn-info">查看</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>PAY-002</td>
                                                <td>李小華</td>
                                                <td>進階舞蹈課程</td>
                                                <td>NT$ 5,000</td>
                                                <td>銀行轉帳</td>
                                                <td><span class="badge badge-warning">待處理</span></td>
                                                <td>2024-01-15 16:45</td>
                                                <td>
                                                    <a href="#" class="btn btn-sm btn-info">查看</a>
                                                </td>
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
            // 營收趨勢圖
            var revenueCtx = document.getElementById('revenueChart').getContext('2d');
            var revenueChart = new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: ['1月', '2月', '3月', '4月', '5月', '6月'],
                    datasets: [{
                        label: '營收 (TWD)',
                        data: [120000, 150000, 180000, 160000, 200000, 220000],
                        borderColor: 'rgb(75, 192, 192)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // 付款方式分布圖
            var paymentCtx = document.getElementById('paymentMethodChart').getContext('2d');
            var paymentChart = new Chart(paymentCtx, {
                type: 'doughnut',
                data: {
                    labels: ['信用卡', '銀行轉帳', '現金', '線上支付'],
                    datasets: [{
                        data: [45, 25, 20, 10],
                        backgroundColor: [
                            '#FF6384',
                            '#36A2EB',
                            '#FFCE56',
                            '#4BC0C0'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
@endpush
