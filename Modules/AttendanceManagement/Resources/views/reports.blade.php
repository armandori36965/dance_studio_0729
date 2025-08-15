@extends('attendancemanagement::layouts.master')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>出勤統計報表</h4>
                        <div>
                            <a href="{{ route('attendancemanagement.export-report', request()->query()) }}"
                                class="btn btn-success me-2">
                                <i class="fas fa-download"></i> 匯出 Excel
                            </a>
                            <a href="{{ route('attendancemanagement.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> 返回列表
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- 搜尋表單 -->
                        <form method="GET" action="{{ route('attendancemanagement.reports') }}" class="mb-4">
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="course_id" class="form-label">課程</label>
                                    <select name="course_id" id="course_id" class="form-control">
                                        <option value="">全部課程</option>
                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}"
                                                {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                                {{ $course->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="start_date" class="form-label">開始日期</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control"
                                        value="{{ request('start_date', now()->subMonth()->format('Y-m-d')) }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="end_date" class="form-label">結束日期</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control"
                                        value="{{ request('end_date', now()->format('Y-m-d')) }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> 搜尋
                                        </button>
                                        <a href="{{ route('attendancemanagement.reports') }}" class="btn btn-secondary">
                                            <i class="fas fa-refresh"></i> 重置
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>

                        @if (isset($statistics))
                            <!-- 統計概覽 -->
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body text-center">
                                            <h5>總記錄數</h5>
                                            <h3>{{ number_format($statistics->totalRecords) }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-success text-white">
                                        <div class="card-body text-center">
                                            <h5>出席率</h5>
                                            <h3>{{ $statistics->getAttendanceRatePercentage() }}%</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-warning text-white">
                                        <div class="card-body text-center">
                                            <h5>遲到率</h5>
                                            <h3>{{ $statistics->getLateRatePercentage() }}%</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-danger text-white">
                                        <div class="card-body text-center">
                                            <h5>缺席率</h5>
                                            <h3>{{ $statistics->getAbsentRatePercentage() }}%</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 詳細統計 -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>出勤狀態統計</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="attendanceChart" width="400" height="200"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>課程出勤統計</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>課程</th>
                                                            <th>出席率</th>
                                                            <th>記錄數</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($statistics->courseStatistics as $course)
                                                            <tr>
                                                                <td>{{ $course['name'] }}</td>
                                                                <td>
                                                                    <div class="progress" style="height: 20px;">
                                                                        <div class="progress-bar bg-success"
                                                                            style="width: {{ $course['attendance_rate'] }}%">
                                                                            {{ round($course['attendance_rate'], 1) }}%
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>{{ $course['total'] }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 每日趨勢 -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>每日出勤趨勢</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="dailyTrendChart" width="800" height="300"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info">
                                請選擇搜尋條件以查看出勤統計報表。
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (isset($statistics))
        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // 出勤狀態圓餅圖
                    const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
                    new Chart(attendanceCtx, {
                        type: 'pie',
                        data: {
                            labels: ['出席', '缺席', '遲到', '請假'],
                            datasets: [{
                                data: [
                                    {{ $statistics->presentCount }},
                                    {{ $statistics->absentCount }},
                                    {{ $statistics->lateCount }},
                                    {{ $statistics->excusedCount }}
                                ],
                                backgroundColor: [
                                    '#28a745',
                                    '#dc3545',
                                    '#ffc107',
                                    '#17a2b8'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });

                    // 每日趨勢線圖
                    const dailyCtx = document.getElementById('dailyTrendChart').getContext('2d');
                    const dailyData = @json($statistics->dailyStatistics);

                    new Chart(dailyCtx, {
                        type: 'line',
                        data: {
                            labels: dailyData.map(item => item.date),
                            datasets: [{
                                label: '出席率 (%)',
                                data: dailyData.map(item => item.attendance_rate),
                                borderColor: '#28a745',
                                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                                tension: 0.1
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    max: 100
                                }
                            },
                            plugins: {
                                legend: {
                                    display: true
                                }
                            }
                        }
                    });
                });
            </script>
        @endpush
    @endif
@endsection
