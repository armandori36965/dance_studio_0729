@extends('attendancemanagement::layouts.master')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>出勤記錄詳情</h4>
                        <div>
                            <a href="{{ route('attendancemanagement.edit', $attendance->id->value()) }}"
                                class="btn btn-primary btn-sm">編輯</a>
                            <a href="{{ route('attendancemanagement.index') }}" class="btn btn-secondary btn-sm">返回</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>基本資訊</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>記錄ID：</strong></td>
                                        <td>{{ $attendance->id->value() }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>學生ID：</strong></td>
                                        <td>{{ $attendance->studentId }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>課程ID：</strong></td>
                                        <td>{{ $attendance->courseId }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>出勤日期：</strong></td>
                                        <td>{{ $attendance->attendanceDate->format('Y-m-d') }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5>出勤狀態</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>狀態：</strong></td>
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
                                    </tr>
                                    <tr>
                                        <td><strong>簽到時間：</strong></td>
                                        <td>{{ $attendance->checkInTime?->format('H:i:s') ?? '未記錄' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>簽退時間：</strong></td>
                                        <td>{{ $attendance->checkOutTime?->format('H:i:s') ?? '未記錄' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>記錄人員：</strong></td>
                                        <td>{{ $attendance->recordedBy }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if ($attendance->notes)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5>備註</h5>
                                    <div class="alert alert-info">
                                        {{ $attendance->notes }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row mt-3">
                            <div class="col-12">
                                <h5>時間資訊</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>建立時間：</strong></td>
                                        <td>{{ $attendance->createdAt->format('Y-m-d H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>更新時間：</strong></td>
                                        <td>{{ $attendance->updatedAt->format('Y-m-d H:i:s') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
