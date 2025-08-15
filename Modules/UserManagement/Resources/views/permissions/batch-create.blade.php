@extends('shared::layouts.admin')

@section('title', '批量創建權限')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>批量創建權限</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('usermanagement.permissions.index') }}">權限管理</a>
                            </li>
                            <li class="breadcrumb-item active">批量創建權限</li>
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
                                <h3 class="card-title">批量創建權限</h3>
                            </div>
                            <form action="{{ route('usermanagement.permissions.batch-store') }}" method="POST"
                                id="batchCreateForm">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="module">所屬模組 <span class="text-danger">*</span></label>
                                                <select class="form-control @error('module') is-invalid @enderror"
                                                    id="module" name="module" required>
                                                    <option value="">請選擇模組</option>
                                                    @foreach ($modules as $key => $value)
                                                        <option value="{{ $key }}"
                                                            {{ old('module') == $key ? 'selected' : '' }}>
                                                            {{ $value }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('module')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>預設權限模板</label>
                                                <div class="btn-group-vertical w-100">
                                                    <button type="button" class="btn btn-outline-primary btn-sm"
                                                        onclick="loadCRUDTemplate()">
                                                        CRUD 操作權限
                                                    </button>
                                                    <button type="button" class="btn btn-outline-success btn-sm"
                                                        onclick="loadManagementTemplate()">
                                                        管理權限
                                                    </button>
                                                    <button type="button" class="btn btn-outline-info btn-sm"
                                                        onclick="loadReportTemplate()">
                                                        報表權限
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>權限列表 <span class="text-danger">*</span></label>
                                        <div id="permissionsContainer">
                                            <div class="permission-item border rounded p-3 mb-3">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>權限名稱</label>
                                                            <input type="text" class="form-control"
                                                                name="permissions[0][name]"
                                                                placeholder="例如：usermanagement.create" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>顯示名稱</label>
                                                            <input type="text" class="form-control"
                                                                name="permissions[0][display_name]" placeholder="例如：創建用戶"
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>描述</label>
                                                            <input type="text" class="form-control"
                                                                name="permissions[0][description]" placeholder="權限描述">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <div class="form-group">
                                                            <label>&nbsp;</label>
                                                            <button type="button" class="btn btn-danger btn-sm btn-block"
                                                                onclick="removePermission(this)">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-success btn-sm" onclick="addPermission()">
                                            <i class="fas fa-plus"></i> 新增權限
                                        </button>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> 批量創建
                                    </button>
                                    <a href="{{ route('usermanagement.permissions.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> 返回列表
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

@section('scripts')
    <script>
        let permissionIndex = 1;

        function addPermission() {
            const container = document.getElementById('permissionsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'permission-item border rounded p-3 mb-3';
            newItem.innerHTML = `
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>權限名稱</label>
                    <input type="text" class="form-control" name="permissions[${permissionIndex}][name]" 
                           placeholder="例如：usermanagement.create" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>顯示名稱</label>
                    <input type="text" class="form-control" name="permissions[${permissionIndex}][display_name]" 
                           placeholder="例如：創建用戶" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>描述</label>
                    <input type="text" class="form-control" name="permissions[${permissionIndex}][description]" 
                           placeholder="權限描述">
                </div>
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-sm btn-block" onclick="removePermission(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
            container.appendChild(newItem);
            permissionIndex++;
        }

        function removePermission(button) {
            const item = button.closest('.permission-item');
            if (document.querySelectorAll('.permission-item').length > 1) {
                item.remove();
            } else {
                Swal.fire({
                    title: '無法刪除',
                    text: '至少需要保留一個權限項目',
                    icon: 'warning'
                });
            }
        }

        function loadCRUDTemplate() {
            const module = document.getElementById('module').value;
            if (!module) {
                Swal.fire({
                    title: '請先選擇模組',
                    text: '請先選擇所屬模組',
                    icon: 'warning'
                });
                return;
            }

            const crudPermissions = [{
                    name: `${module}.create`,
                    display_name: '創建',
                    description: '創建新記錄的權限'
                },
                {
                    name: `${module}.read`,
                    display_name: '查看',
                    description: '查看記錄的權限'
                },
                {
                    name: `${module}.update`,
                    display_name: '更新',
                    description: '更新記錄的權限'
                },
                {
                    name: `${module}.delete`,
                    display_name: '刪除',
                    description: '刪除記錄的權限'
                },
                {
                    name: `${module}.list`,
                    display_name: '列表',
                    description: '查看列表的權限'
                }
            ];

            loadTemplate(crudPermissions);
        }

        function loadManagementTemplate() {
            const module = document.getElementById('module').value;
            if (!module) {
                Swal.fire({
                    title: '請先選擇模組',
                    text: '請先選擇所屬模組',
                    icon: 'warning'
                });
                return;
            }

            const managementPermissions = [{
                    name: `${module}.manage`,
                    display_name: '管理',
                    description: '完整管理權限'
                },
                {
                    name: `${module}.approve`,
                    display_name: '審核',
                    description: '審核權限'
                },
                {
                    name: `${module}.export`,
                    display_name: '匯出',
                    description: '匯出資料權限'
                },
                {
                    name: `${module}.import`,
                    display_name: '匯入',
                    description: '匯入資料權限'
                }
            ];

            loadTemplate(managementPermissions);
        }

        function loadReportTemplate() {
            const module = document.getElementById('module').value;
            if (!module) {
                Swal.fire({
                    title: '請先選擇模組',
                    text: '請先選擇所屬模組',
                    icon: 'warning'
                });
                return;
            }

            const reportPermissions = [{
                    name: `${module}.report.view`,
                    display_name: '查看報表',
                    description: '查看報表的權限'
                },
                {
                    name: `${module}.report.export`,
                    display_name: '匯出報表',
                    description: '匯出報表的權限'
                },
                {
                    name: `${module}.report.create`,
                    display_name: '創建報表',
                    description: '創建報表的權限'
                }
            ];

            loadTemplate(reportPermissions);
        }

        function loadTemplate(permissions) {
            const container = document.getElementById('permissionsContainer');
            container.innerHTML = '';
            permissionIndex = 0;

            permissions.forEach((permission, index) => {
                const newItem = document.createElement('div');
                newItem.className = 'permission-item border rounded p-3 mb-3';
                newItem.innerHTML = `
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>權限名稱</label>
                        <input type="text" class="form-control" name="permissions[${index}][name]" 
                               value="${permission.name}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>顯示名稱</label>
                        <input type="text" class="form-control" name="permissions[${index}][display_name]" 
                               value="${permission.display_name}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>描述</label>
                        <input type="text" class="form-control" name="permissions[${index}][description]" 
                               value="${permission.description}">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-sm btn-block" onclick="removePermission(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
                container.appendChild(newItem);
            });

            permissionIndex = permissions.length;
        }

        // 表單提交前驗證
        document.getElementById('batchCreateForm').addEventListener('submit', function(e) {
            const module = document.getElementById('module').value;
            if (!module) {
                e.preventDefault();
                Swal.fire({
                    title: '請選擇模組',
                    text: '請先選擇所屬模組',
                    icon: 'warning'
                });
                return;
            }

            const permissionItems = document.querySelectorAll('.permission-item');
            if (permissionItems.length === 0) {
                e.preventDefault();
                Swal.fire({
                    title: '請新增權限',
                    text: '至少需要新增一個權限',
                    icon: 'warning'
                });
                return;
            }
        });
    </script>
@endsection
