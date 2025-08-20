@extends('shared::layouts.admin')

@section('title', '考勤管理')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>考勤管理</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/">首頁</a></li>
                            <li class="breadcrumb-item active">考勤管理</li>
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
                                <h3 class="card-title">考勤記錄</h3>
                                <div class="card-tools">
                                    <a href="{{ route('attendancemanagement.attendance.mark') }}"
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> 標記考勤
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>學生</th>
                                                <th>課程</th>
                                                <th>日期</th>
                                                <th>狀態</th>
                                                <th>備註</th>
                                                <th>建立時間</th>
                                                <th>操作</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($attendances as $attendance)
                                                <tr>
                                                    <td>{{ $attendance->id }}</td>
                                                    <td>{{ $attendance->student_name }}</td>
                                                    <td>{{ $attendance->course_name }}</td>
                                                    <td>{{ $attendance->date }}</td>
                                                    <td>
                                                        @if ($attendance->status === 'present')
                                                            <span class="badge badge-success">出席</span>
                                                        @elseif($attendance->status === 'absent')
                                                            <span class="badge badge-danger">缺席</span>
                                                        @elseif($attendance->status === 'late')
                                                            <span class="badge badge-warning">遲到</span>
                                                        @else
                                                            <span class="badge badge-secondary">未知</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $attendance->notes }}</td>
                                                    <td>{{ $attendance->created_at }}</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{ route('attendancemanagement.attendance.show', $attendance->id) }}"
                                                                class="btn btn-info btn-sm">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('attendancemanagement.attendance.edit', $attendance->id) }}"
                                                                class="btn btn-warning btn-sm">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center">暫無考勤記錄</td>
                                                </tr>
                                            @endforelse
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
