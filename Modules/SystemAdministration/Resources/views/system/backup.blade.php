@extends('systemadministration::layouts.master')

@section('title', '系統備份')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>系統備份</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item active">系統備份</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">備份管理</h3>
                                <div class="card-tools">
                                    <button class="btn btn-primary btn-sm" data-toggle="modal"
                                        data-target="#createBackupModal">
                                        <i class="fas fa-plus"></i> 創建備份
                                    </button>
                                    <button class="btn btn-secondary btn-sm" id="refresh-btn">
                                        <i class="fas fa-sync-alt"></i> 重新整理
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <select class="form-control" id="type-filter">
                                            <option value="">所有類型</option>
                                            @foreach ($backupTypes as $key => $name)
                                                <option value="{{ $key }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-control" id="status-filter">
                                            <option value="">所有狀態</option>
                                            <option value="pending">待處理</option>
                                            <option value="processing">處理中</option>
                                            <option value="completed">已完成</option>
                                            <option value="failed">失敗</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="backups-table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>名稱</th>
                                                <th>類型</th>
                                                <th>狀態</th>
                                                <th>檔案大小</th>
                                                <th>創建者</th>
                                                <th>創建時間</th>
                                                <th>完成時間</th>
                                                <th>操作</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- 備份資料將通過 AJAX 載入 -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- 創建備份模態框 -->
    <div class="modal fade" id="createBackupModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">創建備份</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="create-backup-form">
                        <div class="form-group">
                            <label for="backup-name">備份名稱 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="backup-name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="backup-type">備份類型 <span class="text-danger">*</span></label>
                            <select class="form-control" id="backup-type" name="type" required>
                                <option value="">請選擇備份類型</option>
                                @foreach ($backupTypes as $key => $name)
                                    <option value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">取消</button>
                    <button type="button" class="btn btn-primary" id="create-backup-btn">創建備份</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // 載入備份列表
                loadBackups();

                // 重新整理按鈕
                $('#refresh-btn').click(function() {
                    loadBackups();
                });

                // 篩選功能
                $('#type-filter, #status-filter').change(function() {
                    loadBackups();
                });

                // 創建備份
                $('#create-backup-btn').click(function() {
                    const form = $('#create-backup-form');
                    const formData = new FormData(form[0]);
                    const data = Object.fromEntries(formData.entries());

                    $.ajax({
                        url: '{{ route('systemadministration.backups.store') }}',
                        method: 'POST',
                        data: data,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '備份創建成功',
                                    text: response.message
                                }).then(() => {
                                    $('#createBackupModal').modal('hide');
                                    form[0].reset();
                                    loadBackups();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '創建失敗',
                                    text: response.message
                                });
                            }
                        },
                        error: function(xhr) {
                            let message = '備份創建失敗';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: '創建失敗',
                                text: message
                            });
                        }
                    });
                });

                function loadBackups() {
                    const type = $('#type-filter').val();
                    const status = $('#status-filter').val();

                    $.ajax({
                        url: '{{ route('systemadministration.backups.getAll') }}',
                        method: 'GET',
                        data: {
                            type,
                            status
                        },
                        success: function(response) {
                            if (response.success) {
                                updateTable(response.data);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '載入失敗',
                                    text: response.message
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: '載入失敗',
                                text: '無法載入備份列表'
                            });
                        }
                    });
                }

                function updateTable(backups) {
                    const tbody = $('#backups-table tbody');
                    tbody.empty();

                    if (backups.length === 0) {
                        tbody.append('<tr><td colspan="9" class="text-center">暫無備份</td></tr>');
                        return;
                    }

                    backups.forEach(function(backup) {
                        const row = `
                <tr>
                    <td>${backup.id}</td>
                    <td>${backup.name}</td>
                    <td>${getBackupTypeName(backup.type)}</td>
                    <td>${getStatusBadge(backup.status)}</td>
                    <td>${backup.file_size ? formatFileSize(backup.file_size) : '-'}</td>
                    <td>${backup.created_by}</td>
                    <td>${formatDate(backup.created_at)}</td>
                    <td>${backup.completed_at ? formatDate(backup.completed_at) : '-'}</td>
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-info" onclick="viewBackup('${backup.id}')">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${backup.status === 'completed' ?
                                `<button class="btn btn-sm btn-success" onclick="downloadBackup('${backup.id}')">
                                            <i class="fas fa-download"></i>
                                        </button>` : ''
                            }
                            <button class="btn btn-sm btn-danger" onclick="deleteBackup('${backup.id}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
                        tbody.append(row);
                    });
                }

                function getBackupTypeName(type) {
                    const types = @json($backupTypes);
                    return types[type] || type;
                }

                function getStatusBadge(status) {
                    const badges = {
                        'pending': '<span class="badge badge-warning">待處理</span>',
                        'processing': '<span class="badge badge-info">處理中</span>',
                        'completed': '<span class="badge badge-success">已完成</span>',
                        'failed': '<span class="badge badge-danger">失敗</span>'
                    };
                    return badges[status] || status;
                }

                function formatFileSize(bytes) {
                    if (bytes === 0) return '0 B';
                    const k = 1024;
                    const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
                }

                function formatDate(dateString) {
                    return new Date(dateString).toLocaleString('zh-TW');
                }
            });

            function viewBackup(id) {
                window.location.href = `/systemadministration/backups/${id}`;
            }

            function downloadBackup(id) {
                $.ajax({
                    url: `/systemadministration/backups/${id}/download`,
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            window.open(response.download_url, '_blank');
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: '下載失敗',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: '下載失敗',
                            text: '無法下載備份'
                        });
                    }
                });
            }

            function deleteBackup(id) {
                Swal.fire({
                    title: '確認刪除',
                    text: '確定要刪除此備份嗎？此操作無法復原。',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '確定刪除',
                    cancelButtonText: '取消'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/systemadministration/backups/${id}`,
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: '刪除成功',
                                        text: response.message
                                    }).then(() => {
                                        loadBackups();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: '刪除失敗',
                                        text: response.message
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: '刪除失敗',
                                    text: '無法刪除備份'
                                });
                            }
                        });
                    }
                });
            }
        </script>
    @endpush
@endsection


