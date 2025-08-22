<form id="createUserForm" action="{{ route('usermanagement.users.store-modal') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="user_name" class="form-label">姓名 <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="user_name"
                    name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="user_email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="user_email"
                    name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="user_phone" class="form-label">電話</label>
                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="user_phone"
                    name="phone" value="{{ old('phone') }}">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="user_role_id" class="form-label">角色 <span class="text-danger">*</span></label>
                <select class="form-control @error('role_id') is-invalid @enderror" id="user_role_id" name="role_id"
                    required>
                    <option value="">請選擇角色</option>
                    @foreach ($roles ?? [] as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->display_name ?? $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="user_password" class="form-label">密碼 <span class="text-danger">*</span></label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="user_password"
                    name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="user_password_confirmation" class="form-label">確認密碼 <span
                        class="text-danger">*</span></label>
                <input type="password" class="form-control" id="user_password_confirmation" name="password_confirmation"
                    required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="user_status" class="form-label">狀態</label>
                <select class="form-control @error('status') is-invalid @enderror" id="user_status" name="status">
                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>啟用</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>停用</option>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>待審核</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="user_avatar" class="form-label">頭像</label>
                <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="user_avatar"
                    name="avatar" accept="image/*">
                @error('avatar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="user_notes" class="form-label">備註</label>
        <textarea class="form-control @error('notes') is-invalid @enderror" id="user_notes" name="notes" rows="3">{{ old('notes') }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fas fa-times"></i> 取消
        </button>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> 創建用戶
        </button>
    </div>
</form>
