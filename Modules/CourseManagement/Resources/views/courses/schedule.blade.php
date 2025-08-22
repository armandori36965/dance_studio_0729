@extends('shared::layouts.admin')

@section('title', '課程排課')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>課程排課</h1>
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
                    <h3 class="card-title">排課資訊</h3>
                </div>
                <div class="card-body">
                    <!-- 課程資訊顯示 -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> 課程資訊</h5>
                                <div id="courseInfo">
                                    <p><strong>課程名稱：</strong><span id="courseName">載入中...</span></p>
                                    <p><strong>教師：</strong><span id="courseTeacher">載入中...</span></p>
                                    <p><strong>校區：</strong><span id="courseCampus">載入中...</span></p>
                                    <p><strong>當前狀態：</strong><span id="courseStatus">載入中...</span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 排課表單 -->
                    <form id="scheduleCourseForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="day_of_week">星期 <span class="text-danger">*</span></label>
                                    <select class="form-control" id="day_of_week" name="day_of_week" required>
                                        <option value="">請選擇星期</option>
                                        <option value="monday">週一</option>
                                        <option value="tuesday">週二</option>
                                        <option value="wednesday">週三</option>
                                        <option value="thursday">週四</option>
                                        <option value="friday">週五</option>
                                        <option value="saturday">週六</option>
                                        <option value="sunday">週日</option>
                                    </select>
                                    <div class="invalid-feedback" id="day_of_weekError"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="room">教室 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="room" name="room"
                                        placeholder="例如：A101、舞蹈教室1" required>
                                    <div class="invalid-feedback" id="roomError"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_time">開始時間 <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" required>
                                    <div class="invalid-feedback" id="start_timeError"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_time">結束時間 <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" required>
                                    <div class="invalid-feedback" id="end_timeError"></div>
                                </div>
                            </div>
                        </div>

                        <!-- 衝突檢查結果 -->
                        <div class="row mb-3" id="conflictCheck" style="display: none;">
                            <div class="col-md-12">
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-exclamation-triangle"></i> 排課衝突檢查</h6>
                                    <div id="conflictDetails"></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-calendar-check"></i> 確認排課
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

    <!-- 現有排課資訊 -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">現有排課</h3>
                </div>
                <div class="card-body">
                    <div id="currentSchedule">
                        <p class="text-muted">載入中...</p>
                    </div>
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

        .schedule-item {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.25rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .schedule-time {
            font-weight: bold;
            color: #007bff;
        }

        .schedule-day {
            color: #6c757d;
        }

        .schedule-room {
            color: #28a745;
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            const courseId = '{{ $id }}';

            // 載入課程資料
            loadCourseData();

            // 載入現有排課
            loadCurrentSchedule();

            // 時間變更時檢查衝突
            $('#start_time, #end_time, #day_of_week, #room').on('change', function() {
                checkScheduleConflict();
            });

            // 表單提交
            $('#scheduleCourseForm').submit(function(e) {
                e.preventDefault();

                // 清除之前的錯誤
                clearErrors();

                // 禁用提交按鈕
                $('#submitBtn').prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> 排課中...');

                const formData = {
                    start_time: $('#start_time').val(),
                    end_time: $('#end_time').val(),
                    day_of_week: $('#day_of_week').val(),
                    room: $('#room').val()
                };

                $.ajax({
                    url: `/coursemanagement/courses/${courseId}/schedule`,
                    method: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '成功',
                                text: '課程排課成功！',
                                showConfirmButton: false,
                                timer: 1500
                            }).then(function() {
                                window.location.href =
                                    '{{ route('coursemanagement.courses.index') }}';
                            });
                        } else {
                            showError('課程排課失敗：' + response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // 驗證錯誤
                            const errors = xhr.responseJSON.errors;
                            displayValidationErrors(errors);
                        } else {
                            showError('課程排課失敗，請稍後再試');
                        }
                    },
                    complete: function() {
                        // 重新啟用提交按鈕
                        $('#submitBtn').prop('disabled', false).html(
                            '<i class="fas fa-calendar-check"></i> 確認排課');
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

                            // 填充課程資訊
                            $('#courseName').text(course.name);
                            $('#courseTeacher').text(course.teacher?.name || '未知教師');
                            $('#courseCampus').text(course.campus?.name || '未知校區');
                            $('#courseStatus').text(getStatusText(course.status));

                            // 如果已有排課，填充表單
                            if (course.schedule) {
                                $('#day_of_week').val(course.schedule.day_of_week);
                                $('#start_time').val(course.schedule.start_time);
                                $('#end_time').val(course.schedule.end_time);
                                $('#room').val(course.schedule.room);
                            }
                        } else {
                            showError('載入課程資料失敗：' + response.message);
                        }
                    },
                    error: function() {
                        showError('載入課程資料失敗');
                    }
                });
            }

            // 載入現有排課
            function loadCurrentSchedule() {
                $.ajax({
                    url: `/coursemanagement/courses/${courseId}/schedule`,
                    method: 'GET',
                    success: function(response) {
                        if (response.success && response.data) {
                            const schedule = response.data;
                            const scheduleHtml = `
                                <div class="schedule-item">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <span class="schedule-day">${getDayText(schedule.day_of_week)}</span>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="schedule-time">${schedule.start_time} - ${schedule.end_time}</span>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="schedule-room">${schedule.room}</span>
                                        </div>
                                        <div class="col-md-3">
                                            <button class="btn btn-sm btn-danger" onclick="removeSchedule()">
                                                <i class="fas fa-trash"></i> 移除排課
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                            $('#currentSchedule').html(scheduleHtml);
                        } else {
                            $('#currentSchedule').html('<p class="text-muted">尚未排課</p>');
                        }
                    },
                    error: function() {
                        $('#currentSchedule').html('<p class="text-muted">載入排課資訊失敗</p>');
                    }
                });
            }

            // 檢查排課衝突
            function checkScheduleConflict() {
                const startTime = $('#start_time').val();
                const endTime = $('#end_time').val();
                const dayOfWeek = $('#day_of_week').val();
                const room = $('#room').val();

                if (!startTime || !endTime || !dayOfWeek || !room) {
                    $('#conflictCheck').hide();
                    return;
                }

                $.ajax({
                    url: `/coursemanagement/courses/${courseId}/check-conflict`,
                    method: 'POST',
                    data: {
                        start_time: startTime,
                        end_time: endTime,
                        day_of_week: dayOfWeek,
                        room: room
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.conflicts && response.conflicts.length > 0) {
                            let conflictHtml = '<ul>';
                            response.conflicts.forEach(function(conflict) {
                                conflictHtml +=
                                    `<li>${conflict.course_name} (${conflict.start_time} - ${conflict.end_time})</li>`;
                            });
                            conflictHtml += '</ul>';
                            $('#conflictDetails').html(conflictHtml);
                            $('#conflictCheck').show();
                        } else {
                            $('#conflictCheck').hide();
                        }
                    },
                    error: function() {
                        $('#conflictCheck').hide();
                    }
                });
            }

            // 移除排課
            window.removeSchedule = function() {
                Swal.fire({
                    title: '確認移除排課',
                    text: '確定要移除這個課程的排課嗎？',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '確定移除',
                    cancelButtonText: '取消'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/coursemanagement/courses/${courseId}/remove-schedule`,
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('成功', '排課已移除', 'success');
                                    loadCurrentSchedule();
                                } else {
                                    showError('移除排課失敗：' + response.message);
                                }
                            },
                            error: function() {
                                showError('移除排課失敗');
                            }
                        });
                    }
                });
            };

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

            // 獲取狀態文字
            function getStatusText(status) {
                const statuses = {
                    'draft': '草稿',
                    'scheduled': '已排課',
                    'active': '進行中',
                    'completed': '已完成',
                    'cancelled': '已取消'
                };
                return statuses[status] || status;
            }

            // 獲取星期文字
            function getDayText(day) {
                const days = {
                    'monday': '週一',
                    'tuesday': '週二',
                    'wednesday': '週三',
                    'thursday': '週四',
                    'friday': '週五',
                    'saturday': '週六',
                    'sunday': '週日'
                };
                return days[day] || day;
            }
        });
    </script>
@stop
