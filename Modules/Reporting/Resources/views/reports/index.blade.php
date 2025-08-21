@extends('reporting::layouts.master')

@section('title', '報表管理')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>報表管理</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item active">報表管理</li>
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
                                <h3 class="card-title">報表列表</h3>
                                <div class="card-tools">
                                    <a href="{{ route('reporting.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> 生成新報表
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <select class="form-control" id="type-filter">
                                            <option value="">所有類型</option>
                                            @foreach ($reportTypes as $key => $name)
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
                                    <div class="col-md-3">
                                        <button class="btn btn-secondary" id="refresh-btn">
                                            <i class="fas fa-sync-alt"></i> 重新整理
                                        </button>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="reports-table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>名稱</th>
                                                <th>類型</th>
                                                <th>狀態</th>
                                                <th>生成者</th>
                                                <th>生成時間</th>
                                                <th>完成時間</th>
                                                <th>操作</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- 報表資料將通過 AJAX 載入 -->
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

    @push('scripts')
        <script>
            $(document).ready(function() {
                // 載入報表列表
                loadReports();

                // 重新整理按鈕
                $('#refresh-btn').click(function() {
                    loadReports();
                });

                // 篩選功能
                $('#type-filter, #status-filter').change(function() {
                    loadReports();
                });

                function loadReports() {
                    const type = $('#type-filter').val();
                    const status = $('#status-filter').val();

                    $.ajax({
                        url: '{{ route('reporting.index') }}',
                        method: 'GET',
                        data: {
                            type,
                            status
                        },
                        success: function(response) {
                            // 更新表格內容
                            updateTable(response.reports);
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: '載入失敗',
                                text: '無法載入報表列表'
                            });
                        }
                    });
                }

                function updateTable(reports) {
                    const tbody = $('#reports-table tbody');
                    tbody.empty();

                    if (reports.length === 0) {
                        tbody.append('<tr><td colspan="8" class="text-center">暫無報表</td></tr>');
                        return;
                    }

                    reports.forEach(function(report) {
                        const row = `
                <tr>
                    <td>${report.id}</td>
                    <td>${report.name}</td>
                    <td>${getReportTypeName(report.type)}</td>
                    <td>${getStatusBadge(report.status)}</td>
                    <td>${report.generated_by}</td>
                    <td>${formatDate(report.generated_at)}</td>
                    <td>${report.completed_at ? formatDate(report.completed_at) : '-'}</td>
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-info" onclick="viewReport(${report.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${report.status === 'completed' ?
                                `<button class="btn btn-sm btn-success" onclick="downloadReport(${report.id})">
                                            <i class="fas fa-download"></i>
                                        </button>` : ''
                            }
                        </div>
                    </td>
                </tr>
            `;
                        tbody.append(row);
                    });
                }

                function getReportTypeName(type) {
                    const types = @json($reportTypes);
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

                function formatDate(dateString) {
                    return new Date(dateString).toLocaleString('zh-TW');
                }
            });

            function viewReport(id) {
                window.location.href = `/reporting/${id}`;
            }

            function downloadReport(id) {
                $.ajax({
                    url: `/reporting/${id}/download`,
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
                            text: '無法下載報表'
                        });
                    }
                });
            }
        </script>
    @endpush
@endsection


