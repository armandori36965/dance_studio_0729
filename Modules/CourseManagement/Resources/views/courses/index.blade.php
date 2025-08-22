@extends('shared::layouts.admin')

@section('page_title', '課程管理')

@section('breadcrumb')
    <li class="breadcrumb-item active">課程管理</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>課程管理</h1>
        <a href="{{ route('coursemanagement.courses.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> 新增課程
        </a>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">課程列表</h3>
                    <div class="card-tools">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <input type="text" id="searchInput" class="form-control float-right" placeholder="搜尋課程...">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-default" id="searchBtn">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- 篩選器 -->
                    <div class="row mb-3">
                        <div class="col-md-2">
                            <select id="statusFilter" class="form-control">
                                <option value="">所有狀態</option>
                                <option value="draft">草稿</option>
                                <option value="scheduled">已排課</option>
                                <option value="active">進行中</option>
                                <option value="completed">已完成</option>
                                <option value="cancelled">已取消</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="levelFilter" class="form-control">
                                <option value="">所有等級</option>
                                <option value="beginner">初級</option>
                                <option value="intermediate">中級</option>
                                <option value="advanced">高級</option>
                                <option value="expert">專家級</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-secondary" id="clearFilters">
                                <i class="fas fa-times"></i> 清除篩選
                            </button>
                        </div>
                    </div>

                    <!-- 課程表格 -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="coursesTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>課程名稱</th>
                                    <th>教師</th>
                                    <th>校區</th>
                                    <th>等級</th>
                                    <th>狀態</th>
                                    <th>價格</th>
                                    <th>學生數</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- 資料將由JavaScript動態載入 -->
                            </tbody>
                        </table>
                    </div>

                    <!-- 分頁 -->
                    <div class="d-flex justify-content-center">
                        <nav aria-label="課程分頁">
                            <ul class="pagination" id="pagination">
                                <!-- 分頁將由JavaScript動態生成 -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 刪除確認對話框 -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">確認刪除</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>確定要刪除這個課程嗎？此操作無法復原。</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">取消</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">確定刪除</button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .status-badge {
            font-size: 0.8em;
            padding: 0.25em 0.6em;
        }

        .level-badge {
            font-size: 0.8em;
            padding: 0.25em 0.6em;
        }

        .table th {
            background-color: #f4f6f9;
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            let currentPage = 1;
            let currentFilters = {};
            let courseToDelete = null;

            // 載入課程列表
            function loadCourses(page = 1) {
                const params = {
                    page: page,
                    ...currentFilters
                };

                $.ajax({
                    url: '{{ route('coursemanagement.courses.api.index') }}',
                    method: 'GET',
                    data: params,
                    success: function(response) {
                        if (response.success) {
                            renderCourses(response.data);
                            renderPagination(response.meta);
                        } else {
                            showError('載入課程列表失敗：' + response.message);
                        }
                    },
                    error: function() {
                        showError('載入課程列表失敗');
                    }
                });
            }

            // 渲染課程表格
            function renderCourses(courses) {
                const tbody = $('#coursesTable tbody');
                tbody.empty();

                if (courses.length === 0) {
                    tbody.append('<tr><td colspan="9" class="text-center">沒有找到課程</td></tr>');
                    return;
                }

                courses.forEach(function(course) {
                    const row = `
                <tr>
                    <td>${course.id}</td>
                    <td>
                        <strong>${course.name}</strong>
                        ${course.description ? '<br><small class="text-muted">' + course.description + '</small>' : ''}
                    </td>
                    <td>${course.teacher?.name || '未知教師'}</td>
                    <td>${course.campus?.name || '未知校區'}</td>
                    <td><span class="badge level-badge badge-info">${getLevelText(course.level)}</span></td>
                    <td><span class="badge status-badge ${getStatusBadgeClass(course.status)}">${getStatusText(course.status)}</span></td>
                    <td>NT$ ${course.price}</td>
                    <td>${course.enrolled_students_count || 0} / ${course.max_students}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="${course.links.edit}" class="btn btn-info" title="編輯">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="${course.links.schedule}" class="btn btn-warning" title="排課">
                                <i class="fas fa-calendar"></i>
                            </a>
                            <button class="btn btn-danger delete-course" data-id="${course.id}" title="刪除">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
                    tbody.append(row);
                });
            }

            // 渲染分頁
            function renderPagination(meta) {
                const pagination = $('#pagination');
                pagination.empty();

                if (meta.last_page <= 1) return;

                // 上一頁
                if (meta.current_page > 1) {
                    pagination.append(`
                <li class="page-item">
                    <a class="page-link" href="#" data-page="${meta.current_page - 1}">上一頁</a>
                </li>
            `);
                }

                // 頁碼
                for (let i = 1; i <= meta.last_page; i++) {
                    const active = i === meta.current_page ? 'active' : '';
                    pagination.append(`
                <li class="page-item ${active}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `);
                }

                // 下一頁
                if (meta.current_page < meta.last_page) {
                    pagination.append(`
                <li class="page-item">
                    <a class="page-link" href="#" data-page="${meta.current_page + 1}">下一頁</a>
                </li>
            `);
                }
            }

            // 獲取等級文字
            function getLevelText(level) {
                const levels = {
                    'beginner': '初級',
                    'intermediate': '中級',
                    'advanced': '高級',
                    'expert': '專家級'
                };
                return levels[level] || level;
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

            // 獲取狀態徽章樣式
            function getStatusBadgeClass(status) {
                const classes = {
                    'draft': 'badge-secondary',
                    'scheduled': 'badge-info',
                    'active': 'badge-success',
                    'completed': 'badge-primary',
                    'cancelled': 'badge-danger'
                };
                return classes[status] || 'badge-secondary';
            }

            // 顯示錯誤訊息
            function showError(message) {
                Swal.fire({
                    icon: 'error',
                    title: '錯誤',
                    text: message
                });
            }

            // 顯示成功訊息
            function showSuccess(message) {
                Swal.fire({
                    icon: 'success',
                    title: '成功',
                    text: message
                });
            }

            // 事件監聽器
            $('#searchBtn').click(function() {
                currentFilters.search = $('#searchInput').val();
                currentPage = 1;
                loadCourses(currentPage);
            });

            $('#searchInput').keypress(function(e) {
                if (e.which === 13) {
                    $('#searchBtn').click();
                }
            });

            $('#statusFilter').change(function() {
                currentFilters.status = $(this).val();
                currentPage = 1;
                loadCourses(currentPage);
            });

            $('#levelFilter').change(function() {
                currentFilters.level = $(this).val();
                currentPage = 1;
                loadCourses(currentPage);
            });

            $('#clearFilters').click(function() {
                $('#searchInput').val('');
                $('#statusFilter').val('');
                $('#levelFilter').val('');
                currentFilters = {};
                currentPage = 1;
                loadCourses(currentPage);
            });

            // 分頁點擊
            $(document).on('click', '.page-link', function(e) {
                e.preventDefault();
                const page = $(this).data('page');
                if (page) {
                    currentPage = page;
                    loadCourses(currentPage);
                }
            });

            // 刪除課程
            $(document).on('click', '.delete-course', function() {
                courseToDelete = $(this).data('id');
                $('#deleteModal').modal('show');
            });

            $('#confirmDelete').click(function() {
                if (!courseToDelete) return;

                $.ajax({
                    url: `/coursemanagement/courses/${courseToDelete}`,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            showSuccess('課程刪除成功');
                            $('#deleteModal').modal('hide');
                            loadCourses(currentPage);
                        } else {
                            showError('課程刪除失敗：' + response.message);
                        }
                    },
                    error: function() {
                        showError('課程刪除失敗');
                    }
                });
            });

            // 初始載入
            loadCourses();
        });
    </script>
@stop
