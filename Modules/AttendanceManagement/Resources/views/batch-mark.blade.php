@extends('attendancemanagement::layouts.master')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>批次標記出勤</h4>
                        <a href="{{ route('attendancemanagement.index') }}" class="btn btn-secondary">返回列表</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('attendancemanagement.batch-mark') }}" id="batchMarkForm">
                            @csrf

                            <!-- 課程和日期選擇 -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="course_id" class="form-label">選擇課程 <span
                                            class="text-danger">*</span></label>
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
                                        value="{{ old('attendance_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}"
                                        required>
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
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const courseSelect = document.getElementById('course_id');
                const dateInput = document.getElementById('attendance_date');
                const studentsTableBody = document.getElementById('studentsTableBody');
                const noStudentsMessage = document.getElementById('noStudentsMessage');
                const submitBtn = document.getElementById('submitBtn');
                const form = document.getElementById('batchMarkForm');

                // 當課程改變時載入學生列表
                courseSelect.addEventListener('change', function() {
                    loadStudents();
                });

                // 載入學生列表
                function loadStudents() {
                    const courseId = courseSelect.value;
                    const attendanceDate = dateInput.value;

                    if (!courseId || !attendanceDate) {
                        studentsTableBody.innerHTML = '';
                        noStudentsMessage.style.display = 'block';
                        submitBtn.disabled = true;
                        return;
                    }

                    // 顯示載入中
                    studentsTableBody.innerHTML = '<tr><td colspan="3" class="text-center">載入中...</td></tr>';
                    noStudentsMessage.style.display = 'none';

                    // 發送 AJAX 請求獲取學生列表
                    fetch(`/api/attendancemanagement/course-students?course_id=${courseId}&date=${attendanceDate}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.students.length > 0) {
                                renderStudentsTable(data.students);
                                submitBtn.disabled = false;
                            } else {
                                studentsTableBody.innerHTML =
                                    '<tr><td colspan="3" class="text-center">該課程沒有學生</td></tr>';
                                submitBtn.disabled = true;
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            studentsTableBody.innerHTML =
                                '<tr><td colspan="3" class="text-center text-danger">載入失敗</td></tr>';
                            submitBtn.disabled = true;
                        });
                }

                // 渲染學生表格
                function renderStudentsTable(students) {
                    studentsTableBody.innerHTML = '';

                    students.forEach(student => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                <td>${student.name}</td>
                <td>
                    <select name="student_attendances[${student.id}]" class="form-control" required>
                        <option value="">請選擇</option>
                        <option value="present">出席</option>
                        <option value="absent">缺席</option>
                        <option value="late">遲到</option>
                        <option value="excused">請假</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="student_notes[${student.id}]" class="form-control" 
                           placeholder="個別備註（可選）">
                </td>
            `;
                        studentsTableBody.appendChild(row);
                    });
                }

                // 表單提交前驗證
                form.addEventListener('submit', function(e) {
                    const selectedStudents = document.querySelectorAll('select[name^="student_attendances["]');
                    let hasSelection = false;

                    selectedStudents.forEach(select => {
                        if (select.value) {
                            hasSelection = true;
                        }
                    });

                    if (!hasSelection) {
                        e.preventDefault();
                        alert('請至少為一名學生選擇出勤狀態');
                        return false;
                    }
                });
            });
        </script>
    @endpush
@endsection
