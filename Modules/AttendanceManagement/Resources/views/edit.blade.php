@extends('attendancemanagement::layouts.master')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4>編輯出勤記錄</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('attendancemanagement.update', $attendance->id->value()) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="status" class="form-label">出勤狀態</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="present" {{ $attendance->status === 'present' ? 'selected' : '' }}>出席
                                    </option>
                                    <option value="absent" {{ $attendance->status === 'absent' ? 'selected' : '' }}>缺席
                                    </option>
                                    <option value="late" {{ $attendance->status === 'late' ? 'selected' : '' }}>遲到
                                    </option>
                                    <option value="excused" {{ $attendance->status === 'excused' ? 'selected' : '' }}>請假
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="check_in_time" class="form-label">簽到時間</label>
                                <input type="time" name="check_in_time" id="check_in_time" class="form-control"
                                    value="{{ $attendance->checkInTime?->format('H:i') }}">
                            </div>

                            <div class="mb-3">
                                <label for="check_out_time" class="form-label">簽退時間</label>
                                <input type="time" name="check_out_time" id="check_out_time" class="form-control"
                                    value="{{ $attendance->checkOutTime?->format('H:i') }}">
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">備註</label>
                                <textarea name="notes" id="notes" class="form-control" rows="3">{{ $attendance->notes }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('attendancemanagement.show', $attendance->id->value()) }}"
                                    class="btn btn-secondary">取消</a>
                                <button type="submit" class="btn btn-primary">更新記錄</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
