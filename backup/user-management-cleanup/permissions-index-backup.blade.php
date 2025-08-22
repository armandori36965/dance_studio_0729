@extends('shared::layouts.admin')

@section('title', '權限管理')
@section('page_title', '權限管理')

@section('breadcrumb')
    <li class="breadcrumb-item active">權限管理</li>
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">權限列表</h3>
                            <div class="card-tools">
                                <a href="{{ route('usermanagement.permissions.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> 新增權限
                                </a>
                                <a href="{{ route('usermanagement.permissions.batch-create') }}"
                                    class="btn btn-success btn-sm">
                                    <i class="fas fa-layer-group"></i> 批量創建
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- 搜尋和篩選 -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="searchInput" placeholder="搜尋權限...">
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" id="moduleFilter">
                                        <option value="">所有模組</option>
                                        <option value="usermanagement">用戶管理</option>
                                        <option value="campusmanagement">校區管理</option>
                                        <option value="coursemanagement">課程管理</option>
                                        <option value="attendancemanagement">出勤管理</option>
                                        <option value="financialmanagement">財務管理</option>
                                        <option value="reporting">報表管理</option>
                                        <option value="systemadministration">系統管理</option>
                                        <option value="dashboard">儀表板</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" id="usageFilter">
                                        <option value="">所有權限</option>
                                        <option value="used">已使用</option>
                                        <option value="unused">未使用</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-outline-secondary btn-block" id="resetFilters">
                                        <i class="fas fa-undo"></i> 重置
                                    </button>
                                </div>
                            </div>

                            <!-- 統計資訊 -->
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info"><i class="fas fa-shield-alt"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">總權限數</span>
                                            <span class="info-box-number" id="totalPermissions">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">已使用</span>
                                            <span class="info-box-number" id="usedPermissions">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-warning"><i
                                                class="fas fa-exclamation-triangle"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">未使用</span>
                                            <span class="info-box-number" id="unusedPermissions">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-primary"><i class="fas fa-users"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">模組數</span>
                                            <span class="info-box-number" id="totalModules">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 權限卡片 -->
                            <div class="row" id="permissionsContainer">
                                @foreach ($permissions as $module => $modulePermissions)
                                    <div class="col-12 mb-4">
                                        <div class="card card-outline card-primary">
                                            <div class="card-header">
                                                <h5 class="card-title">
                                                    @php
                                                        $moduleNames = [
                                                            'usermanagement' => '用戶管理',
                                                            'campusmanagement' => '校區管理',
                                                            'coursemanagement' => '課程管理',
                                                            'attendancemanagement' => '出勤管理',
                                                            'financialmanagement' => '財務管理',
                                                            'reporting' => '報表管理',
                                                            'systemadministration' => '系統管理',
                                                            'dashboard' => '儀表板',
                                                        ];
                                                    @endphp
                                                    <i class="fas fa-cube mr-2"></i>
                                                    {{ $moduleNames[$module] ?? ucfirst($module) }} 模組
                                                    <span
                                                        class="badge badge-primary ml-2">{{ count($modulePermissions) }}</span>
                                                </h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    @foreach ($modulePermissions as $permission)
                                                        <div class="col-md-6 col-lg-4 permission-card"
                                                            data-module="{{ $module }}"
                                                            data-usage="{{ $permission->roles_count > 0 || $permission->users_count > 0 ? 'used' : 'unused' }}">
                                                            <div class="card card-outline card-secondary h-100">
                                                                <div class="card-header">
                                                                    <h6 class="card-title">
                                                                        @php
                                                                            $displayNames = [
                                                                                // 用戶管理模組
                                                                                'usermanagement.create' => '建立用戶',
                                                                                'usermanagement.update' => '更新用戶',
                                                                                'usermanagement.delete' => '刪除用戶',
                                                                                'usermanagement.view' => '查看用戶',
                                                                                'usermanagement.read' => '讀取用戶',
                                                                                'usermanagement.list' => '列出用戶',
                                                                                'usermanagement.activate' => '啟用用戶',
                                                                                'usermanagement.deactivate' =>
                                                                                    '停用用戶',
                                                                                'usermanagement.assign_role' =>
                                                                                    '分配角色',
                                                                                'usermanagement.roles.view' =>
                                                                                    '查看角色',

                                                                                // 校區管理模組
                                                                                'campusmanagement.create' => '建立校區',
                                                                                'campusmanagement.update' => '更新校區',
                                                                                'campusmanagement.delete' => '刪除校區',
                                                                                'campusmanagement.view' => '查看校區',
                                                                                'campusmanagement.read' => '讀取校區',

                                                                                // 課程管理模組
                                                                                'coursemanagement.create' => '建立課程',
                                                                                'coursemanagement.update' => '更新課程',
                                                                                'coursemanagement.delete' => '刪除課程',
                                                                                'coursemanagement.view' => '查看課程',
                                                                                'coursemanagement.read' => '讀取課程',
                                                                                'coursemanagement.list' => '列出課程',
                                                                                'coursemanagement.schedule' => '排課',
                                                                                'coursemanagement.enroll' => '報名課程',

                                                                                // 出勤管理模組
                                                                                'attendancemanagement.create' =>
                                                                                    '建立出勤記錄',
                                                                                'attendancemanagement.update' =>
                                                                                    '更新出勤記錄',
                                                                                'attendancemanagement.delete' =>
                                                                                    '刪除出勤記錄',
                                                                                'attendancemanagement.view' =>
                                                                                    '查看出勤記錄',
                                                                                'attendancemanagement.read' =>
                                                                                    '讀取出勤記錄',
                                                                                'attendancemanagement.list' =>
                                                                                    '列出出勤記錄',
                                                                                'attendancemanagement.mark' =>
                                                                                    '標記出勤',
                                                                                'attendancemanagement.report' =>
                                                                                    '出勤報表',

                                                                                // 財務管理模組
                                                                                'financialmanagement.create' =>
                                                                                    '建立付款記錄',
                                                                                'financialmanagement.update' =>
                                                                                    '更新付款記錄',
                                                                                'financialmanagement.delete' =>
                                                                                    '刪除付款記錄',
                                                                                'financialmanagement.view' =>
                                                                                    '查看付款記錄',
                                                                                'financialmanagement.read' =>
                                                                                    '讀取付款記錄',
                                                                                'financialmanagement.list' =>
                                                                                    '列出付款記錄',
                                                                                'financialmanagement.refund' =>
                                                                                    '退款處理',
                                                                                'financialmanagement.invoice' =>
                                                                                    '產生發票',
                                                                                'financialmanagement.process_payment' =>
                                                                                    '處理付款',
                                                                                'financialmanagement.create_payment' =>
                                                                                    '建立付款',
                                                                                'financialmanagement.update_payment' =>
                                                                                    '更新付款',
                                                                                'financialmanagement.delete_payment' =>
                                                                                    '刪除付款',
                                                                                'financialmanagement.view_payment' =>
                                                                                    '查看付款',
                                                                                'financialmanagement.list_payments' =>
                                                                                    '列出付款',
                                                                                'financialmanagement.edit_payment' =>
                                                                                    '編輯付款',
                                                                                'financialmanagement.generate_invoice' =>
                                                                                    '產生發票',
                                                                                'financialmanagement.create_invoice' =>
                                                                                    '建立發票',
                                                                                'financialmanagement.update_invoice' =>
                                                                                    '更新發票',
                                                                                'financialmanagement.delete_invoice' =>
                                                                                    '刪除發票',
                                                                                'financialmanagement.view_invoice' =>
                                                                                    '查看發票',
                                                                                'financialmanagement.list_invoices' =>
                                                                                    '列出發票',
                                                                                'financialmanagement.edit_invoice' =>
                                                                                    '編輯發票',
                                                                                'financialmanagement.view_statistics' =>
                                                                                    '查看統計',
                                                                                'financialmanagement.view_finance' =>
                                                                                    '查看財務',

                                                                                // 報表模組
                                                                                'reporting.generate' => '產生報表',
                                                                                'reporting.view' => '查看報表',
                                                                                'reporting.export' => '匯出報表',
                                                                                'reporting.manage_templates' =>
                                                                                    '管理報表範本',

                                                                                // 系統管理模組
                                                                                'systemadministration.config' =>
                                                                                    '系統配置',
                                                                                'systemadministration.backup' =>
                                                                                    '系統備份',
                                                                                'systemadministration.logs' =>
                                                                                    '查看日誌',
                                                                                'systemadministration.view' =>
                                                                                    '查看系統',
                                                                                'systemadministration.create' =>
                                                                                    '建立系統設定',
                                                                                'systemadministration.update' =>
                                                                                    '更新系統設定',
                                                                                'systemadministration.delete' =>
                                                                                    '刪除系統設定',
                                                                                'systemadministration.read' =>
                                                                                    '讀取系統設定',
                                                                                'systemadministration.view_backups' =>
                                                                                    '查看備份',
                                                                                'systemadministration.view_audit_logs' =>
                                                                                    '查看審計日誌',
                                                                                'systemadministration.view_maintenance' =>
                                                                                    '查看維護',

                                                                                // 儀表板模組
                                                                                'dashboard.view' => '查看儀表板',
                                                                                'dashboard.stats' => '查看統計',
                                                                                'dashboard.realtime' => '即時資料',
                                                                            ];
                                                                        @endphp
                                                                        <span
                                                                            class="badge badge-primary">{{ $displayNames[$permission->name] ?? $permission->name }}</span>
                                                                    </h6>
                                                                    <div class="card-tools">
                                                                        <small
                                                                            class="text-muted">{{ $permission->name }}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="card-body">
                                                                    <p class="card-text">
                                                                        <small
                                                                            class="text-muted">{{ $permission->description ?: '無描述' }}</small>
                                                                    </p>
                                                                    <div class="row text-center">
                                                                        <div class="col-6">
                                                                            <small class="text-muted">角色</small>
                                                                            <div><span
                                                                                    class="badge badge-info">{{ $permission->roles_count }}</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <small class="text-muted">用戶</small>
                                                                            <div><span
                                                                                    class="badge badge-success">{{ $permission->users_count }}</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="card-footer">
                                                                    <div class="btn-group btn-group-sm w-100">
                                                                        <a href="{{ route('usermanagement.permissions.show', $permission->id) }}"
                                                                            class="btn btn-info" title="查看">
                                                                            <i class="fas fa-eye"></i>
                                                                        </a>
                                                                        <a href="{{ route('usermanagement.permissions.edit', $permission->id) }}"
                                                                            class="btn btn-warning" title="編輯">
                                                                            <i class="fas fa-edit"></i>
                                                                        </a>
                                                                        @if ($permission->roles_count == 0 && $permission->users_count == 0)
                                                                            <button type="button" class="btn btn-danger"
                                                                                onclick="confirmDeletePermission({{ $permission->id }}, '{{ $permission->name }}')"
                                                                                title="刪除">
                                                                                <i class="fas fa-trash"></i>
                                                                            </button>
                                                                        @else
                                                                            <button type="button" class="btn btn-danger"
                                                                                disabled title="無法刪除：仍有角色或用戶使用此權限">
                                                                                <i class="fas fa-trash"></i>
                                                                            </button>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- 分頁 -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">顯示 <span id="visibleCount">0</span> 個權限</small>
                                        </div>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                                id="prevPage" disabled>
                                                <i class="fas fa-chevron-left"></i> 上一頁
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                                id="nextPage">
                                                下一頁 <i class="fas fa-chevron-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        // 分頁設定
        let currentPage = 1;
        const itemsPerPage = 12;
        let filteredPermissions = [];

        // 初始化
        $(document).ready(function() {
            updateStatistics();
            setupEventListeners();
            filterPermissions();
        });

        // 設定事件監聽器
        function setupEventListeners() {
            $('#searchInput').on('input', filterPermissions);
            $('#moduleFilter').on('change', filterPermissions);
            $('#usageFilter').on('change', filterPermissions);
            $('#resetFilters').on('click', resetFilters);
            $('#prevPage').on('click', () => changePage(-1));
            $('#nextPage').on('click', () => changePage(1));
        }

        // 篩選權限
        function filterPermissions() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const moduleFilter = $('#moduleFilter').val();
            const usageFilter = $('#usageFilter').val();

            $('.permission-card').each(function() {
                const card = $(this);
                const module = card.data('module');
                const usage = card.data('usage');
                const permissionName = card.find('.card-title .badge').text().toLowerCase();
                const permissionCode = card.find('.card-tools small').text().toLowerCase();

                let show = true;

                // 搜尋篩選
                if (searchTerm && !permissionName.includes(searchTerm) && !permissionCode.includes(searchTerm)) {
                    show = false;
                }

                // 模組篩選
                if (moduleFilter && module !== moduleFilter) {
                    show = false;
                }

                // 使用狀態篩選
                if (usageFilter && usage !== usageFilter) {
                    show = false;
                }

                card.toggle(show);
            });

            currentPage = 1;
            updatePagination();
            updateStatistics();
        }

        // 重置篩選器
        function resetFilters() {
            $('#searchInput').val('');
            $('#moduleFilter').val('');
            $('#usageFilter').val('');
            filterPermissions();
        }

        // 更新分頁
        function updatePagination() {
            const visibleCards = $('.permission-card:visible');
            const totalPages = Math.ceil(visibleCards.length / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;

            visibleCards.hide();
            visibleCards.slice(startIndex, endIndex).show();

            $('#prevPage').prop('disabled', currentPage === 1);
            $('#nextPage').prop('disabled', currentPage >= totalPages);

            $('#visibleCount').text(visibleCards.length);
        }

        // 切換頁面
        function changePage(direction) {
            const visibleCards = $('.permission-card:visible');
            const totalPages = Math.ceil(visibleCards.length / itemsPerPage);

            currentPage += direction;
            currentPage = Math.max(1, Math.min(currentPage, totalPages));

            updatePagination();
        }

        // 更新統計資訊
        function updateStatistics() {
            const totalPermissions = $('.permission-card').length;
            const usedPermissions = $('.permission-card[data-usage="used"]').length;
            const unusedPermissions = $('.permission-card[data-usage="unused"]').length;
            const totalModules = $('.permission-card').map(function() {
                return $(this).data('module');
            }).get().filter((value, index, self) => self.indexOf(value) === index).length;

            $('#totalPermissions').text(totalPermissions);
            $('#usedPermissions').text(usedPermissions);
            $('#unusedPermissions').text(unusedPermissions);
            $('#totalModules').text(totalModules);
        }

        // 確認刪除權限
        function confirmDeletePermission(permissionId, permissionName) {
            Swal.fire({
                title: '確認刪除',
                text: `確定要刪除權限「${permissionName}」嗎？此操作無法復原。`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '確定刪除',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `{{ route('usermanagement.permissions.index') }}/${permissionId}`;
                    form.innerHTML = `
                        @csrf
                        @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endsection
