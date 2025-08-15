@extends('shared::layouts.admin')

@section('title', '編輯權限')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>編輯權限</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('usermanagement.permissions.index') }}">權限管理</a>
                            </li>
                            <li class="breadcrumb-item active">編輯權限</li>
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
                                <h3 class="card-title">權限資訊</h3>
                            </div>
                            <form action="{{ route('usermanagement.permissions.update', $permission->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">權限名稱 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('name') is-invalid @enderror" id="name"
                                                    name="name" value="{{ old('name', $permission->name) }}"
                                                    placeholder="例如：usermanagement.create" required>
                                                @error('name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                                <small class="form-text text-muted">權限名稱必須是唯一的，建議使用模組.操作格式</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="display_name">顯示名稱 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('display_name') is-invalid @enderror"
                                                    id="display_name" name="display_name"
                                                    value="{{ old('display_name', $permission->display_name) }}"
                                                    placeholder="例如：創建用戶" required>
                                                @error('display_name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                                <small class="form-text text-muted">在介面中顯示的名稱</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="module">所屬模組 <span class="text-danger">*</span></label>
                                                <select class="form-control @error('module') is-invalid @enderror"
                                                    id="module" name="module" required>
                                                    <option value="">請選擇模組</option>
                                                    @foreach ($modules as $key => $value)
                                                        <option value="{{ $key }}"
                                                            {{ old('module', $permission->module) == $key ? 'selected' : '' }}>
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
                                                <label for="guard_name">守衛名稱 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('guard_name') is-invalid @enderror"
                                                    id="guard_name" name="guard_name"
                                                    value="{{ old('guard_name', $permission->guard_name) }}"
                                                    placeholder="例如：web" required>
                                                @error('guard_name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                                <small class="form-text text-muted">通常使用 web 或 api</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="description">描述</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                            rows="3" placeholder="權限描述">{{ old('description', $permission->description) }}</textarea>
                                        @error('description')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> 更新權限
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
