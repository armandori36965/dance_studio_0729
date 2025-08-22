@extends('shared::layouts.admin')

@section('page_title', '報表管理')

@section('breadcrumb')
    <li class="breadcrumb-item active">報表管理</li>
@endsection

@section('content')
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
@endsection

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
                        type: type,
                        status: status
                    },
                    success: function(response) {
                        // 處理報表資料顯示
                        $('#reports-table tbody').html(response.html);
                    },
                    error: function() {
                        console.error('載入報表失敗');
                    }
                });
            }
        });
    </script>
@endpush
