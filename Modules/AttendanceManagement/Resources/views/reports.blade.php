@extends('shared::layouts.admin')

@section('page_title', '出勤統計報表')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('attendancemanagement.index') }}">出勤管理</a></li>
    <li class="breadcrumb-item active">統計報表</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">出勤統計報表</h3>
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
                                        <h5 class="card-title">出勤狀態分布</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="attendanceChart" width="400" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">每日出勤趨勢</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="trendChart" width="400" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 詳細記錄表格 -->
                        @if (isset($attendances) && count($attendances) > 0)
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title">詳細記錄</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>日期</th>
                                                            <th>課程</th>
                                                            <th>學生</th>
                                                            <th>狀態</th>
                                                            <th>簽到時間</th>
                                                            <th>簽退時間</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($attendances as $attendance)
                                                            <tr>
                                                                <td>{{ $attendance->attendanceDate->format('Y-m-d') }}</td>
                                                                <td>{{ $attendance->courseId }}</td>
                                                                <td>{{ $attendance->studentId }}</td>
                                                                <td>
                                                                    @switch($attendance->status)
                                                                        @case('present')
                                                                            <span class="badge bg-success">出席</span>
                                                                        @break

                                                                        @case('absent')
                                                                            <span class="badge bg-danger">缺席</span>
                                                                        @break

                                                                        @case('late')
                                                                            <span class="badge bg-warning">遲到</span>
                                                                        @break

                                                                        @case('excused')
                                                                            <span class="badge bg-info">請假</span>
                                                                        @break

                                                                        @default
                                                                            <span
                                                                                class="badge bg-secondary">{{ $attendance->status }}</span>
                                                                    @endswitch
                                                                </td>
                                                                <td>{{ $attendance->checkInTime?->format('H:i:s') ?? '-' }}
                                                                </td>
                                                                <td>{{ $attendance->checkOutTime?->format('H:i:s') ?? '-' }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info">
                            請選擇搜尋條件以查看統計報表。
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if (isset($statistics))
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            $(document).ready(function() {
                // 出勤狀態分布圖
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

                // 每日出勤趨勢圖
                const trendCtx = document.getElementById('trendChart').getContext('2d');
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($statistics->getDailyLabels()) !!},
                        datasets: [{
                            label: '出席率',
                            data: {!! json_encode($statistics->getDailyAttendanceRates()) !!},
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
                                max: 100,
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
@endpush
