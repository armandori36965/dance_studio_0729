@extends('shared::layouts.admin')

@section('page_title', '批次標記出勤')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('attendancemanagement.index') }}">出勤管理</a></li>
    <li class="breadcrumb-item active">批次標記</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">批次標記出勤</h3>
                    <a href="{{ route('attendancemanagement.index') }}" class="btn btn-secondary">返回列表</a>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('attendancemanagement.batch-mark') }}" id="batchMarkForm">
                        @csrf

                        <!-- 課程和日期選擇 -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="course_id" class="form-label">選擇課程 <span class="text-danger">*</span></label>
                                <select name="course_id" id="course_id" class="form-control" required>
                                    <option value="">請選擇課程</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}"
                                            {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="attendance_date" class="form-label">出勤日期 <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="attendance_date" id="attendance_date" class="form-control"
                                    value="{{ old('attendance_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                                @error('attendance_date')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 學生列表 -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5>學生出勤狀態</h5>
                                <div id="studentsList" class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>學生姓名</th>
                                                <th>出勤狀態</th>
                                                <th>備註</th>
                                            </tr>
                                        </thead>
                                        <tbody id="studentsTableBody">
                                            <!-- 學生列表將通過 AJAX 載入 -->
                                        </tbody>
                                    </table>
                                </div>
                                <div id="noStudentsMessage" class="alert alert-info" style="display: none;">
                                    請先選擇課程以載入學生列表
                                </div>
                            </div>
                        </div>

                        <!-- 備註 -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label for="notes" class="form-label">備註</label>
                                <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="可選的備註資訊">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 提交按鈕 -->
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                    <i class="fas fa-save"></i> 批次標記出勤
                                </button>
                                <a href="{{ route('attendancemanagement.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> 取消
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // 課程選擇變更時載入學生列表
            $('#course_id').change(function() {
                const courseId = $(this).val();
                const attendanceDate = $('#attendance_date').val();

                if (courseId && attendanceDate) {
                    loadStudents(courseId, attendanceDate);
                } else {
                    $('#studentsTableBody').empty();
                    $('#noStudentsMessage').show();
                    $('#studentsList').hide();
                    $('#submitBtn').prop('disabled', true);
                }
            });

            // 日期選擇變更時重新載入學生列表
            $('#attendance_date').change(function() {
                const courseId = $('#course_id').val();
                const attendanceDate = $(this).val();

                if (courseId && attendanceDate) {
                    loadStudents(courseId, attendanceDate);
                }
            });

            function loadStudents(courseId, attendanceDate) {
                $.ajax({
                    url: '{{ route('attendancemanagement.get-students') }}',
                    method: 'GET',
                    data: {
                        course_id: courseId,
                        attendance_date: attendanceDate
                    },
                    success: function(response) {
                        if (response.students && response.students.length > 0) {
                            renderStudentsTable(response.students);
                            $('#studentsList').show();
                            $('#noStudentsMessage').hide();
                            $('#submitBtn').prop('disabled', false);
                        } else {
                            $('#studentsTableBody').empty();
                            $('#noStudentsMessage').text('該課程沒有學生或所有學生已有出勤記錄').show();
                            $('#studentsList').hide();
                            $('#submitBtn').prop('disabled', true);
                        }
                    },
                    error: function() {
                        $('#studentsTableBody').empty();
                        $('#noStudentsMessage').text('載入學生列表失敗').show();
                        $('#studentsList').hide();
                        $('#submitBtn').prop('disabled', true);
                    }
                });
            }

            function renderStudentsTable(students) {
                const tbody = $('#studentsTableBody');
                tbody.empty();

                students.forEach(function(student) {
                    const row = `
                        <tr>
                            <td>${student.name}</td>
                            <td>
                                <select name="attendance_status[${student.id}]" class="form-control" required>
                                    <option value="present" ${student.current_status === 'present' ? 'selected' : ''}>出席</option>
                                    <option value="absent" ${student.current_status === 'absent' ? 'selected' : ''}>缺席</option>
                                    <option value="late" ${student.current_status === 'late' ? 'selected' : ''}>遲到</option>
                                    <option value="excused" ${student.current_status === 'excused' ? 'selected' : ''}>請假</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="student_notes[${student.id}]" class="form-control"
                                       placeholder="個別備註" value="${student.notes || ''}">
                            </td>
                        </tr>
                    `;
                    tbody.append(row);
                });
            }

            // 表單提交前驗證
            $('#batchMarkForm').submit(function(e) {
                const courseId = $('#course_id').val();
                const attendanceDate = $('#attendance_date').val();

                if (!courseId || !attendanceDate) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: '驗證失敗',
                        text: '請選擇課程和出勤日期'
                    });
                    return false;
                }
            });
        });
    </script>
@endpush
