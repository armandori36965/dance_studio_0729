@extends('shared::layouts.admin')

@section('title', '編輯課程')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>編輯課程</h1>
        <a href="{{ route('coursemanagement.courses.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> 返回列表
        </a>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">課程資訊</h3>
                </div>
                <div class="card-body">
                    <form id="editCourseForm">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">課程名稱 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                    <div class="invalid-feedback" id="nameError"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="teacher_id">教師 <span class="text-danger">*</span></label>
                                    <select class="form-control" id="teacher_id" name="teacher_id" required>
                                        <option value="">請選擇教師</option>
                                        <!-- 教師選項將由JavaScript動態載入 -->
                                    </select>
                                    <div class="invalid-feedback" id="teacher_idError"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="campus_id">校區 <span class="text-danger">*</span></label>
                                    <select class="form-control" id="campus_id" name="campus_id" required>
                                        <option value="">請選擇校區</option>
                                        <!-- 校區選項將由JavaScript動態載入 -->
                                    </select>
                                    <div class="invalid-feedback" id="campus_idError"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="level">課程等級 <span class="text-danger">*</span></label>
                                    <select class="form-control" id="level" name="level" required>
                                        <option value="">請選擇等級</option>
                                        <option value="beginner">初級</option>
                                        <option value="intermediate">中級</option>
                                        <option value="advanced">高級</option>
                                        <option value="expert">專家級</option>
                                    </select>
                                    <div class="invalid-feedback" id="levelError"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="max_students">最大學生數 <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="max_students" name="max_students"
                                        min="1" max="100" required>
                                    <div class="invalid-feedback" id="max_studentsError"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="price">課程價格 <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">NT$</span>
                                        </div>
                                        <input type="number" class="form-control" id="price" name="price"
                                            min="0" step="0.01" required>
                                    </div>
                                    <div class="invalid-feedback" id="priceError"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="duration_minutes">課程時長（分鐘） <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="duration_minutes" name="duration_minutes"
                                        min="30" max="480" required>
                                    <div class="invalid-feedback" id="duration_minutesError"></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">課程描述</label>
                            <textarea class="form-control" id="description" name="description" rows="4" maxlength="1000"
                                placeholder="請描述課程內容、目標等..."></textarea>
                            <small class="form-text text-muted">最多1000個字符</small>
                            <div class="invalid-feedback" id="descriptionError"></div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save"></i> 更新課程
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="history.back()">
                                <i class="fas fa-times"></i> 取消
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .form-group label {
            font-weight: 600;
        }

        .invalid-feedback {
            display: block;
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            const courseId = '{{ $id }}';

            // 載入課程資料
            loadCourseData();

            // 載入教師列表
            loadTeachers();

            // 載入校區列表
            loadCampuses();

            // 表單提交
            $('#editCourseForm').submit(function(e) {
                e.preventDefault();

                // 清除之前的錯誤
                clearErrors();

                // 禁用提交按鈕
                $('#submitBtn').prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> 更新中...');

                const formData = {
                    name: $('#name').val(),
                    description: $('#description').val(),
                    teacher_id: $('#teacher_id').val(),
                    campus_id: $('#campus_id').val(),
                    max_students: $('#max_students').val(),
                    price: $('#price').val(),
                    duration_minutes: $('#duration_minutes').val(),
                    level: $('#level').val()
                };

                $.ajax({
                    url: `/coursemanagement/courses/${courseId}`,
                    method: 'PUT',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '成功',
                                text: '課程更新成功！',
                                showConfirmButton: false,
                                timer: 1500
                            }).then(function() {
                                window.location.href =
                                    '{{ route('coursemanagement.courses.index') }}';
                            });
                        } else {
                            showError('課程更新失敗：' + response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // 驗證錯誤
                            const errors = xhr.responseJSON.errors;
                            displayValidationErrors(errors);
                        } else {
                            showError('課程更新失敗，請稍後再試');
                        }
                    },
                    complete: function() {
                        // 重新啟用提交按鈕
                        $('#submitBtn').prop('disabled', false).html(
                            '<i class="fas fa-save"></i> 更新課程');
                    }
                });
            });

            // 載入課程資料
            function loadCourseData() {
                $.ajax({
                    url: `/coursemanagement/courses/${courseId}`,
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            const course = response.data;

                            // 填充表單資料
                            $('#name').val(course.name);
                            $('#description').val(course.description);
                            $('#teacher_id').val(course.teacher_id);
                            $('#campus_id').val(course.campus_id);
                            $('#max_students').val(course.max_students);
                            $('#price').val(course.price);
                            $('#duration_minutes').val(course.duration_minutes);
                            $('#level').val(course.level);
                        } else {
                            showError('載入課程資料失敗：' + response.message);
                        }
                    },
                    error: function() {
                        showError('載入課程資料失敗');
                    }
                });
            }

            // 載入教師列表
            function loadTeachers() {
                $.ajax({
                    url: '/api/teachers',
                    method: 'GET',
                    success: function(response) {
                        const select = $('#teacher_id');
                        response.data.forEach(function(teacher) {
                            select.append(
                                `<option value="${teacher.id}">${teacher.name}</option>`);
                        });
                    },
                    error: function() {
                        // 如果沒有API，使用靜態資料
                        const teachers = [{
                                id: 1,
                                name: '張老師'
                            },
                            {
                                id: 2,
                                name: '李老師'
                            },
                            {
                                id: 3,
                                name: '王老師'
                            }
                        ];
                        const select = $('#teacher_id');
                        teachers.forEach(function(teacher) {
                            select.append(
                                `<option value="${teacher.id}">${teacher.name}</option>`);
                        });
                    }
                });
            }

            // 載入校區列表
            function loadCampuses() {
                $.ajax({
                    url: '/api/campuses',
                    method: 'GET',
                    success: function(response) {
                        const select = $('#campus_id');
                        response.data.forEach(function(campus) {
                            select.append(
                                `<option value="${campus.id}">${campus.name}</option>`);
                        });
                    },
                    error: function() {
                        // 如果沒有API，使用靜態資料
                        const campuses = [{
                                id: 1,
                                name: '台北校區'
                            },
                            {
                                id: 2,
                                name: '台中校區'
                            },
                            {
                                id: 3,
                                name: '高雄校區'
                            }
                        ];
                        const select = $('#campus_id');
                        campuses.forEach(function(campus) {
                            select.append(
                                `<option value="${campus.id}">${campus.name}</option>`);
                        });
                    }
                });
            }

            // 顯示驗證錯誤
            function displayValidationErrors(errors) {
                Object.keys(errors).forEach(function(field) {
                    const errorElement = $(`#${field}Error`);
                    const inputElement = $(`#${field}`);

                    errorElement.text(errors[field][0]);
                    inputElement.addClass('is-invalid');
                });
            }

            // 清除錯誤
            function clearErrors() {
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            }

            // 顯示錯誤訊息
            function showError(message) {
                Swal.fire({
                    icon: 'error',
                    title: '錯誤',
                    text: message
                });
            }

            // 字數統計
            $('#description').on('input', function() {
                const maxLength = 1000;
                const currentLength = $(this).val().length;
                const remaining = maxLength - currentLength;

                if (remaining < 0) {
                    $(this).val($(this).val().substring(0, maxLength));
                }
            });
        });
    </script>
@stop
