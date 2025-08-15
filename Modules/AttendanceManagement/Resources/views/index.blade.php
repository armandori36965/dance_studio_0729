@extends('attendancemanagement::layouts.master')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>出勤記錄管理</h4>
                        <div>
                            <a href="{{ route('attendancemanagement.batch-mark-form') }}" class="btn btn-warning me-2">
                                <i class="fas fa-users"></i> 批次標記
                            </a>
                            <a href="{{ route('attendancemanagement.reports') }}" class="btn btn-info me-2">
                                <i class="fas fa-chart-bar"></i> 統計報表
                            </a>
                            <a href="{{ route('attendancemanagement.create') }}" class="btn btn-primary">建立新記錄</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- 搜尋表單 -->
                        <form method="GET" action="{{ route('attendancemanagement.index') }}" class="mb-4">
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="student_id" class="form-label">學生</label>
                                    <select name="student_id" id="student_id" class="form-control">
                                        <option value="">全部學生</option>
                                        @foreach ($students ?? [] as $student)
                                            <option value="{{ $student->id }}"
                                                {{ request('student_id') == $student->id ? 'selected' : '' }}>
                                                {{ $student->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="course_id" class="form-label">課程</label>
                                    <select name="course_id" id="course_id" class="form-control">
                                        <option value="">全部課程</option>
                                        @foreach ($courses ?? [] as $course)
                                            <option value="{{ $course->id }}"
                                                {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                                {{ $course->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="start_date" class="form-label">開始日期</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control"
                                        value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-2">
                                    <label for="end_date" class="form-label">結束日期</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control"
                                        value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-2">
                                    <label for="status" class="form-label">狀態</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="">全部狀態</option>
                                        <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>出席
                                        </option>
                                        <option value="absent" {{ request('status') === 'absent' ? 'selected' : '' }}>缺席
                                        </option>
                                        <option value="late" {{ request('status') === 'late' ? 'selected' : '' }}>遲到
                                        </option>
                                        <option value="excused" {{ request('status') === 'excused' ? 'selected' : '' }}>請假
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">搜尋</button>
                                    <a href="{{ route('attendancemanagement.index') }}" class="btn btn-secondary">重置</a>
                                </div>
                            </div>
                        </form>

                        <!-- 出勤記錄表格 -->
                        @if (isset($attendances) && count($attendances) > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>學生</th>
                                            <th>課程</th>
                                            <th>日期</th>
                                            <th>狀態</th>
                                            <th>簽到時間</th>
                                            <th>簽退時間</th>
                                            <th>記錄人員</th>
                                            <th>操作</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($attendances as $attendance)
                                            <tr>
                                                <td>{{ $attendance->id->value() }}</td>
                                                <td>{{ $attendance->studentId }}</td>
                                                <td>{{ $attendance->courseId }}</td>
                                                <td>{{ $attendance->attendanceDate->format('Y-m-d') }}</td>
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
                                                            <span class="badge bg-secondary">{{ $attendance->status }}</span>
                                                    @endswitch
                                                </td>
                                                <td>{{ $attendance->checkInTime?->format('H:i:s') ?? '-' }}</td>
                                                <td>{{ $attendance->checkOutTime?->format('H:i:s') ?? '-' }}</td>
                                                <td>{{ $attendance->recordedBy }}</td>
                                                <td>
                                                    <a href="{{ route('attendancemanagement.show', $attendance->id->value()) }}"
                                                        class="btn btn-sm btn-info">查看</a>
                                                    <a href="{{ route('attendancemanagement.edit', $attendance->id->value()) }}"
                                                        class="btn btn-sm btn-warning">編輯</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                目前沒有出勤記錄。
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
