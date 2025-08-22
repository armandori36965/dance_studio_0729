<form id="createRoleForm" action="{{ route('usermanagement.roles.store-modal') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="role_name" class="form-label">角色名稱 <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="role_name"
                    name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="role_display_name" class="form-label">顯示名稱 <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('display_name') is-invalid @enderror"
                    id="role_display_name" name="display_name" value="{{ old('display_name') }}" required>
                @error('display_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="role_description" class="form-label">描述</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="role_description" name="description"
            rows="3">{{ old('description') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label">
            <i class="fas fa-shield-alt"></i> 權限分配
        </label>
        <div class="permissions-container" style="max-height: 300px; overflow-y: auto;">
            @foreach ($permissions->groupBy('module') as $module => $modulePermissions)
                <div class="card mb-2">
                    <div class="card-header py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-folder"></i> {{ $module }}
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        @foreach ($modulePermissions as $permission)
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input"
                                    id="role_permission_{{ $permission->id }}" name="permissions[]"
                                    value="{{ $permission->id }}">
                                <label class="custom-control-label" for="role_permission_{{ $permission->id }}">
                                    {{ $permission->display_name ?? $permission->name }}
                                    <small class="text-muted">({{ $permission->name }})</small>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fas fa-times"></i> 取消
        </button>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> 創建角色
        </button>
    </div>
</form>
