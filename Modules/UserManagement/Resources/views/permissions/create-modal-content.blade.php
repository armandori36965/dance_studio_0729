<form id="createPermissionForm" action="{{ route('usermanagement.permissions.store-modal') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="permission_name" class="form-label">權限名稱 <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="permission_name"
                    name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="permission_display_name" class="form-label">顯示名稱 <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('display_name') is-invalid @enderror"
                    id="permission_display_name" name="display_name" value="{{ old('display_name') }}" required>
                @error('display_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="permission_module" class="form-label">所屬模組 <span class="text-danger">*</span></label>
                <select class="form-control @error('module') is-invalid @enderror" id="permission_module" name="module"
                    required>
                    <option value="">選擇模組</option>
                    <option value="usermanagement" {{ old('module') == 'usermanagement' ? 'selected' : '' }}>用戶管理
                    </option>
                    <option value="campusmanagement" {{ old('module') == 'campusmanagement' ? 'selected' : '' }}>校區管理
                    </option>
                    <option value="coursemanagement" {{ old('module') == 'coursemanagement' ? 'selected' : '' }}>課程管理
                    </option>
                    <option value="attendancemanagement"
                        {{ old('module') == 'attendancemanagement' ? 'selected' : '' }}>出勤管理</option>
                    <option value="financialmanagement" {{ old('module') == 'financialmanagement' ? 'selected' : '' }}>
                        財務管理</option>
                    <option value="systemadministration"
                        {{ old('module') == 'systemadministration' ? 'selected' : '' }}>系統管理</option>
                    <option value="general" {{ old('module') == 'general' ? 'selected' : '' }}>一般權限</option>
                </select>
                @error('module')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="permission_guard_name" class="form-label">守衛名稱</label>
                <input type="text" class="form-control @error('guard_name') is-invalid @enderror"
                    id="permission_guard_name" name="guard_name" value="{{ old('guard_name', 'web') }}" required>
                @error('guard_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="permission_description" class="form-label">描述</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="permission_description" name="description"
            rows="3">{{ old('description') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fas fa-times"></i> 取消
        </button>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> 創建權限
        </button>
    </div>
</form>
