@extends('shared::layouts.admin')

@section('page_title', '生成報表')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reporting.index') }}">報表管理</a></li>
    <li class="breadcrumb-item active">生成報表</li>
@endsection

@section('content')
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
                            <input type="date" class="form-control" id="start_date" name="parameters[start_date]">
                        </div>

                        <div class="form-group">
                            <label for="end_date">結束日期</label>
                            <input type="date" class="form-control" id="end_date" name="parameters[end_date]">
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // 報表類型變更時更新說明和顯示相關欄位
            $('#type').change(function() {
                const type = $(this).val();
                updateReportDescription(type);
                showRelevantFields(type);
            });

            // 表單提交
            $('#report-form').submit(function(e) {
                e.preventDefault();

                const formData = new FormData(this);

                $.ajax({
                    url: '{{ route('reporting.generate') }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '報表生成成功',
                                text: '報表已加入生成佇列，請稍後查看結果。'
                            }).then(() => {
                                window.location.href = '{{ route('reporting.index') }}';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: '生成失敗',
                                text: response.message || '報表生成失敗'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: '生成失敗',
                            text: '無法連接到伺服器'
                        });
                    }
                });
            });

            function updateReportDescription(type) {
                const descriptions = {
                    'attendance': '出勤統計報表：顯示指定期間內的學生出勤情況，包括出席率、缺席率等統計數據。',
                    'financial': '財務報表：顯示指定期間內的收入、支出、付款記錄等財務相關數據。',
                    'course': '課程報表：顯示課程相關統計，包括課程參與度、學生滿意度等。',
                    'user': '用戶報表：顯示用戶活動統計，包括登入記錄、操作記錄等。'
                };

                $('#report-description').html(`<p>${descriptions[type] || '請選擇報表類型以查看詳細說明。'}</p>`);
            }

            function showRelevantFields(type) {
                // 隱藏所有動態欄位
                $('#campus-group, #course-group, #user-group').hide();

                // 根據報表類型顯示相關欄位
                switch (type) {
                    case 'attendance':
                    case 'course':
                        $('#campus-group, #course-group').show();
                        break;
                    case 'user':
                        $('#user-group').show();
                        break;
                }

                // 載入相關選項
                if (type === 'attendance' || type === 'course') {
                    loadCampuses();
                    loadCourses();
                } else if (type === 'user') {
                    loadUsers();
                }
            }

            function loadCampuses() {
                $.ajax({
                    url: '/api/campuses',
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
                    url: '/api/courses',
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
                    url: '/api/users',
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
        });
    </script>
@endpush
