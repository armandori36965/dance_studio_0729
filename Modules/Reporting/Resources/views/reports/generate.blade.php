@extends('reporting::layouts.master')

@section('title', '生成報表')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>生成報表</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('reporting.index') }}">報表管理</a></li>
                            <li class="breadcrumb-item active">生成報表</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">報表設定</h3>
                            </div>
                            <div class="card-body">
                                <form id="report-form">
                                    <div class="form-group">
                                        <label for="name">報表名稱 <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="type">報表類型 <span class="text-danger">*</span></label>
                                        <select class="form-control" id="type" name="type" required>
                                            <option value="">請選擇報表類型</option>
                                            @foreach ($reportTypes as $key => $name)
                                                <option value="{{ $key }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="start_date">開始日期</label>
                                        <input type="date" class="form-control" id="start_date"
                                            name="parameters[start_date]">
                                    </div>

                                    <div class="form-group">
                                        <label for="end_date">結束日期</label>
                                        <input type="date" class="form-control" id="end_date"
                                            name="parameters[end_date]">
                                    </div>

                                    <div class="form-group" id="campus-group" style="display: none;">
                                        <label for="campus_id">校區</label>
                                        <select class="form-control" id="campus_id" name="parameters[campus_id]">
                                            <option value="">所有校區</option>
                                            <!-- 校區選項將通過 AJAX 載入 -->
                                        </select>
                                    </div>

                                    <div class="form-group" id="course-group" style="display: none;">
                                        <label for="course_id">課程</label>
                                        <select class="form-control" id="course_id" name="parameters[course_id]">
                                            <option value="">所有課程</option>
                                            <!-- 課程選項將通過 AJAX 載入 -->
                                        </select>
                                    </div>

                                    <div class="form-group" id="user-group" style="display: none;">
                                        <label for="user_id">用戶</label>
                                        <select class="form-control" id="user_id" name="parameters[user_id]">
                                            <option value="">所有用戶</option>
                                            <!-- 用戶選項將通過 AJAX 載入 -->
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-file-alt"></i> 生成報表
                                        </button>
                                        <a href="{{ route('reporting.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> 返回
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">報表說明</h3>
                            </div>
                            <div class="card-body">
                                <div id="report-description">
                                    <p>請選擇報表類型以查看詳細說明。</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // 報表類型變更事件
                $('#type').change(function() {
                    const type = $(this).val();
                    updateFormFields(type);
                    updateDescription(type);
                });

                // 表單提交
                $('#report-form').submit(function(e) {
                    e.preventDefault();
                    generateReport();
                });

                function updateFormFields(type) {
                    // 隱藏所有可選欄位
                    $('#campus-group, #course-group, #user-group').hide();

                    // 根據類型顯示相關欄位
                    switch (type) {
                        case 'course':
                            $('#campus-group, #course-group').show();
                            loadCampuses();
                            loadCourses();
                            break;
                        case 'attendance':
                            $('#campus-group, #course-group').show();
                            loadCampuses();
                            loadCourses();
                            break;
                        case 'financial':
                            $('#campus-group').show();
                            loadCampuses();
                            break;
                        case 'user':
                            $('#user-group').show();
                            loadUsers();
                            break;
                    }
                }

                function updateDescription(type) {
                    const descriptions = {
                        'course': `
                <h5>課程報表</h5>
                <p>生成課程相關的統計報表，包括：</p>
                <ul>
                    <li>課程開設統計</li>
                    <li>學生報名情況</li>
                    <li>教師授課統計</li>
                    <li>課程收入分析</li>
                </ul>
            `,
                        'attendance': `
                <h5>考勤報表</h5>
                <p>生成考勤相關的統計報表，包括：</p>
                <ul>
                    <li>出勤率統計</li>
                    <li>缺勤分析</li>
                    <li>學生考勤記錄</li>
                    <li>教師考勤統計</li>
                </ul>
            `,
                        'financial': `
                <h5>財務報表</h5>
                <p>生成財務相關的統計報表，包括：</p>
                <ul>
                    <li>收入統計</li>
                    <li>支出分析</li>
                    <li>付款記錄</li>
                    <li>發票統計</li>
                </ul>
            `,
                        'user': `
                <h5>用戶報表</h5>
                <p>生成用戶相關的統計報表，包括：</p>
                <ul>
                    <li>用戶註冊統計</li>
                    <li>角色權限分析</li>
                    <li>用戶活躍度</li>
                    <li>登入記錄</li>
                </ul>
            `
                    };

                    $('#report-description').html(descriptions[type] || '<p>請選擇報表類型以查看詳細說明。</p>');
                }

                function loadCampuses() {
                    $.ajax({
                        url: '/api/campusmanagement/campuses',
                        method: 'GET',
                        success: function(response) {
                            const select = $('#campus_id');
                            select.find('option:not(:first)').remove();

                            response.data.forEach(function(campus) {
                                select.append(
                                    `<option value="${campus.id}">${campus.name}</option>`);
                            });
                        }
                    });
                }

                function loadCourses() {
                    $.ajax({
                        url: '/api/coursemanagement/courses',
                        method: 'GET',
                        success: function(response) {
                            const select = $('#course_id');
                            select.find('option:not(:first)').remove();

                            response.data.forEach(function(course) {
                                select.append(
                                    `<option value="${course.id}">${course.name}</option>`);
                            });
                        }
                    });
                }

                function loadUsers() {
                    $.ajax({
                        url: '/api/usermanagement/users',
                        method: 'GET',
                        success: function(response) {
                            const select = $('#user_id');
                            select.find('option:not(:first)').remove();

                            response.data.forEach(function(user) {
                                select.append(`<option value="${user.id}">${user.name}</option>`);
                            });
                        }
                    });
                }

                function generateReport() {
                    const formData = new FormData($('#report-form')[0]);
                    const data = Object.fromEntries(formData.entries());

                    // 處理參數
                    const parameters = {};
                    Object.keys(data).forEach(key => {
                        if (key.startsWith('parameters[')) {
                            const paramKey = key.replace('parameters[', '').replace(']', '');
                            if (data[key]) {
                                parameters[paramKey] = data[key];
                            }
                        }
                    });

                    const reportData = {
                        name: data.name,
                        type: data.type,
                        parameters: parameters
                    };

                    $.ajax({
                        url: '{{ route('reporting.store') }}',
                        method: 'POST',
                        data: reportData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '報表生成請求已提交',
                                    text: response.message,
                                    showConfirmButton: true
                                }).then((result) => {
                                    window.location.href = '{{ route('reporting.index') }}';
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '生成失敗',
                                    text: response.message
                                });
                            }
                        },
                        error: function(xhr) {
                            let message = '報表生成失敗';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: '生成失敗',
                                text: message
                            });
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection


