<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="name" class="form-label">姓名 <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name', $user->name ?? '') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                name="email" value="{{ old('email', $user->email->toString() ?? '') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="phone" class="form-label">電話</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                name="phone" value="{{ old('phone', $user->phone ?? '') }}">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="role_id" class="form-label">角色 <span class="text-danger">*</span></label>
            <select class="form-control @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required>
                <option value="">請選擇角色</option>
                @foreach ($roles ?? [] as $role)
                    <option value="{{ $role->id }}"
                        {{ old('role_id', $user->roleId->toString() ?? '') == $role->id ? 'selected' : '' }}>
                        {{ $role->display_name }}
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
            <label for="password" class="form-label">密碼 <small class="text-muted">(留空表示不修改)</small></label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                name="password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="password_confirmation" class="form-label">確認密碼</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="status" class="form-label">狀態</label>
            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                <option value="active"
                    {{ old('status', $user->status->value ?? 'active') == 'active' ? 'selected' : '' }}>啟用</option>
                <option value="inactive"
                    {{ old('status', $user->status->value ?? '') == 'inactive' ? 'selected' : '' }}>停用</option>
                <option value="pending" {{ old('status', $user->status->value ?? '') == 'pending' ? 'selected' : '' }}>
                    待審核</option>
                <option value="suspended"
                    {{ old('status', $user->status->value ?? '') == 'suspended' ? 'selected' : '' }}>暫停</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="avatar" class="form-label">頭像</label>
            <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="avatar"
                name="avatar" accept="image/*">
            @if ($user->avatar ?? false)
                <small class="form-text text-muted">當前頭像: {{ $user->avatar }}</small>
            @endif
            @error('avatar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label for="notes" class="form-label">備註</label>
    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $user->notes ?? '') }}</textarea>
    @error('notes')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
