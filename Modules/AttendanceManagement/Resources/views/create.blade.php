@extends('attendancemanagement::layouts.master')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4>建立出勤記錄</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('attendancemanagement.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="student_id" class="form-label">學生</label>
                                <select name="student_id" id="student_id" class="form-control" required>
                                    <option value="">請選擇學生</option>
                                    @foreach ($students ?? [] as $student)
                                        <option value="{{ $student->id }}">{{ $student->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="course_id" class="form-label">課程</label>
                                <select name="course_id" id="course_id" class="form-control" required>
                                    <option value="">請選擇課程</option>
                                    @foreach ($courses ?? [] as $course)
                                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="attendance_date" class="form-label">出勤日期</label>
                                <input type="date" name="attendance_date" id="attendance_date" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">出勤狀態</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="present">出席</option>
                                    <option value="absent">缺席</option>
                                    <option value="late">遲到</option>
                                    <option value="excused">請假</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="check_in_time" class="form-label">簽到時間</label>
                                <input type="time" name="check_in_time" id="check_in_time" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="check_out_time" class="form-label">簽退時間</label>
                                <input type="time" name="check_out_time" id="check_out_time" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">備註</label>
                                <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('attendancemanagement.index') }}" class="btn btn-secondary">返回</a>
                                <button type="submit" class="btn btn-primary">建立記錄</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
