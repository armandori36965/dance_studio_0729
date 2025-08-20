@extends('shared::layouts.admin')

@section('title', '標記考勤')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>標記考勤</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/">首頁</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('attendancemanagement.attendance.index') }}">考勤管理</a></li>
                            <li class="breadcrumb-item active">標記考勤</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">新增考勤記錄</h3>
                            </div>
                            <form id="markAttendanceForm">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="course_id">課程 <span class="text-danger">*</span></label>
                                                <select class="form-control" id="course_id" name="course_id" required>
                                                    <option value="">請選擇課程</option>
                                                    <!-- 課程選項將由 JavaScript 動態載入 -->
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="student_id">學生 <span class="text-danger">*</span></label>
                                                <select class="form-control" id="student_id" name="student_id" required>
                                                    <option value="">請選擇學生</option>
                                                    <!-- 學生選項將由 JavaScript 動態載入 -->
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="date">日期 <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="date" name="date"
                                                    value="{{ date('Y-m-d') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="status">狀態 <span class="text-danger">*</span></label>
                                                <select class="form-control" id="status" name="status" required>
                                                    <option value="">請選擇狀態</option>
                                                    <option value="present">出席</option>
                                                    <option value="absent">缺席</option>
                                                    <option value="late">遲到</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="notes">備註</label>
                                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="請輸入備註..."></textarea>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> 儲存
                                    </button>
                                    <a href="{{ route('attendancemanagement.attendance.index') }}"
                                        class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> 返回
                                    </a>
                                </div>
                            </form>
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
            // 載入課程列表
            loadCourses();

            // 載入學生列表
            loadStudents();

            // 表單提交
            $('#markAttendanceForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: '{{ route('attendancemanagement.attendance.store') }}',
                    method: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '成功',
                                text: response.message
                            }).then(() => {
                                window.location.href =
                                    '{{ route('attendancemanagement.attendance.index') }}';
                            });
                        }
                    },
                    error: function(xhr) {
                        let message = '系統錯誤';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: '錯誤',
                            text: message
                        });
                    }
                });
            });

            function loadCourses() {
                // 這裡應該從 CourseManagement 模組載入課程列表
                // 暫時使用靜態資料
                $('#course_id').html('<option value="">請選擇課程</option>');
            }

            function loadStudents() {
                // 這裡應該從 UserManagement 模組載入學生列表
                // 暫時使用靜態資料
                $('#student_id').html('<option value="">請選擇學生</option>');
            }
        });
    </script>
@endpush
