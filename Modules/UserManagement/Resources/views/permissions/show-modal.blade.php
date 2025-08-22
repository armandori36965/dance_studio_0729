<div class="row">
    <div class="col-md-3 text-center">
        <div class="img-circle bg-warning d-flex align-items-center justify-content-center mx-auto"
            style="width: 100px; height: 100px;">
            <i class="fas fa-shield-alt text-white" style="font-size: 2.5rem;"></i>
        </div>
        <h5 class="mt-3">{{ $permission->display_name ?: $permission->name }}</h5>
        <p class="text-muted">{{ $permission->name }}</p>
    </div>
    <div class="col-md-9">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tbody>
                        <tr>
                            <th width="100" class="text-muted">權限 ID:</th>
                            <td>{{ $permission->id }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">顯示名稱:</th>
                            <td>{{ $permission->display_name ?: '無顯示名稱' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">權限名稱:</th>
                            <td>{{ $permission->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">守衛:</th>
                            <td>{{ $permission->guard_name }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tbody>
                        <tr>
                            <th width="100" class="text-muted">模組:</th>
                            <td>
                                <span class="badge badge-info">{{ $permission->module ?: '未分類' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">角色數量:</th>
                            <td>
                                <span class="badge badge-primary">{{ $permission->roles->count() }} 角色</span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">創建時間:</th>
                            <td>{{ $permission->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">更新時間:</th>
                            <td>{{ $permission->updated_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        @if ($permission->description)
            <hr>
            <div class="row">
                <div class="col-12">
                    <h6 class="text-muted mb-2">權限描述</h6>
                    <p class="text-muted">{{ $permission->description }}</p>
                </div>
            </div>
        @endif

        @if ($permission->roles->count() > 0)
            <hr>
            <div class="row">
                <div class="col-12">
                    <h6 class="text-muted mb-2">擁有此權限的角色</h6>
                    <div class="row">
                        @foreach ($permission->roles as $role)
                            <div class="col-md-6 mb-1">
                                <span class="badge badge-secondary">
                                    <i class="fas fa-user-tag"></i> {{ $role->display_name ?: $role->name }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
