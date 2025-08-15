@extends('shared::layouts.admin')

@section('title', '編輯角色')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>編輯角色</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('usermanagement.roles.index') }}">角色管理</a></li>
                            <li class="breadcrumb-item active">編輯角色</li>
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
                                <h3 class="card-title">角色資訊</h3>
                            </div>
                            <form action="{{ route('usermanagement.roles.update', $role->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">角色名稱 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('name') is-invalid @enderror" id="name"
                                                    name="name" value="{{ old('name', $role->name) }}"
                                                    placeholder="例如：admin" required>
                                                @error('name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                                <small class="form-text text-muted">角色名稱必須是唯一的，建議使用英文小寫</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="display_name">顯示名稱 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('display_name') is-invalid @enderror"
                                                    id="display_name" name="display_name"
                                                    value="{{ old('display_name', $role->display_name) }}"
                                                    placeholder="例如：系統管理員" required>
                                                @error('display_name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                                <small class="form-text text-muted">在介面中顯示的名稱</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="description">描述</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                            rows="3" placeholder="角色描述">{{ old('description', $role->description) }}</textarea>
                                        @error('description')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>權限設定</label>
                                        <div class="row">
                                            @foreach ($permissions as $module => $modulePermissions)
                                                <div class="col-md-6">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h5 class="card-title">{{ ucfirst($module) }}</h5>
                                                        </div>
                                                        <div class="card-body">
                                                            @foreach ($modulePermissions as $permission)
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input"
                                                                        id="permission_{{ $permission->id }}"
                                                                        name="permissions[]" value="{{ $permission->id }}"
                                                                        {{ in_array($permission->id, old('permissions', $role->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                                    <label class="custom-control-label"
                                                                        for="permission_{{ $permission->id }}">
                                                                        {{ $permission->display_name ?: $permission->name }}
                                                                        @if ($permission->description)
                                                                            <small
                                                                                class="text-muted d-block">{{ $permission->description }}</small>
                                                                        @endif
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> 更新角色
                                    </button>
                                    <a href="{{ route('usermanagement.roles.index') }}" class="btn btn-secondary">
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
        $(document).ready(function() {
            // 全選/取消全選功能
            $('.card-header').each(function() {
                const $header = $(this);
                const $checkboxes = $header.siblings('.card-body').find('input[type="checkbox"]');

                if ($checkboxes.length > 0) {
                    $header.append(
                        '<button type="button" class="btn btn-sm btn-outline-primary float-right select-all">全選</button>'
                    );
                }
            });

            $(document).on('click', '.select-all', function() {
                const $button = $(this);
                const $cardBody = $button.closest('.card').find('.card-body');
                const $checkboxes = $cardBody.find('input[type="checkbox"]');
                const allChecked = $checkboxes.length === $checkboxes.filter(':checked').length;

                $checkboxes.prop('checked', !allChecked);
                $button.text(allChecked ? '全選' : '取消全選');
            });
        });
    </script>
@endsection
