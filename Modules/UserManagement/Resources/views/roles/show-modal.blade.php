<div class="row">
    <div class="col-md-3 text-center">
        <div class="img-circle bg-info d-flex align-items-center justify-content-center mx-auto"
            style="width: 100px; height: 100px;">
            <i class="fas fa-user-tag text-white" style="font-size: 2.5rem;"></i>
        </div>
        <h5 class="mt-3">{{ $role->display_name }}</h5>
        <p class="text-muted">{{ $role->name }}</p>
    </div>
    <div class="col-md-9">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tbody>
                        <tr>
                            <th width="100" class="text-muted">角色 ID:</th>
                            <td>{{ $role->id }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">顯示名稱:</th>
                            <td>{{ $role->display_name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">角色名稱:</th>
                            <td>{{ $role->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">守衛:</th>
                            <td>{{ $role->guard_name }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tbody>
                        <tr>
                            <th width="100" class="text-muted">用戶數量:</th>
                            <td>
                                <span class="badge badge-primary">{{ $role->users_count }} 用戶</span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">權限數量:</th>
                            <td>
                                <span class="badge badge-info">{{ $role->permissions->count() }} 權限</span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">創建時間:</th>
                            <td>{{ $role->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">更新時間:</th>
                            <td>{{ $role->updated_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        @if ($role->description)
            <hr>
            <div class="row">
                <div class="col-12">
                    <h6 class="text-muted mb-2">角色描述</h6>
                    <p class="text-muted">{{ $role->description }}</p>
                </div>
            </div>
        @endif

        @if ($role->permissions->count() > 0)
            <hr>
            <div class="row">
                <div class="col-12">
                    <h6 class="text-muted mb-2">擁有權限</h6>
                    <div class="row">
                        @foreach ($role->permissions as $permission)
                            <div class="col-md-6 mb-1">
                                <span class="badge badge-secondary">
                                    <i class="fas fa-shield-alt"></i>
                                    {{ $permission->display_name ?: $permission->name }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
