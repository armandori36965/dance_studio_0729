@extends('shared::layouts.admin')

@section('title', '編輯用戶')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>編輯用戶</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('usermanagement.users.index') }}">用戶管理</a></li>
                            <li class="breadcrumb-item active">編輯用戶</li>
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
                                <h3 class="card-title">用戶資訊</h3>
                            </div>
                            <form action="{{ route('usermanagement.users.update', $user['id']) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">姓名 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('name') is-invalid @enderror" id="name"
                                                    name="name" value="{{ old('name', $user['name']) }}" required>
                                                @error('name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email">Email</label>
                                                <input type="email" class="form-control" id="email" name="email"
                                                    value="{{ $user['email'] }}" readonly>
                                                <small class="form-text text-muted">Email 不可修改</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone">電話 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('phone') is-invalid @enderror" id="phone"
                                                    name="phone" value="{{ old('phone', $user['phone']) }}" required>
                                                @error('phone')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="status">狀態</label>
                                                <select class="form-control" id="status" name="status">
                                                    <option value="active"
                                                        {{ $user['status'] === 'active' ? 'selected' : '' }}>啟用</option>
                                                    <option value="inactive"
                                                        {{ $user['status'] === 'inactive' ? 'selected' : '' }}>停用</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="avatar">頭像</label>
                                        <div class="input-group">
                                            <input type="file" class="form-control @error('avatar') is-invalid @enderror"
                                                id="avatar" name="avatar" accept="image/*">
                                        </div>
                                        @if ($user['avatar'])
                                            <div class="mt-2">
                                                <img src="{{ $user['avatar'] }}" class="img-thumbnail" width="100"
                                                    alt="當前頭像">
                                                <small class="form-text text-muted">當前頭像</small>
                                            </div>
                                        @endif
                                        @error('avatar')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> 更新
                                    </button>
                                    <a href="{{ route('usermanagement.users.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> 返回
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

@push('scripts')
    <script>
        // 檔案上傳預覽
        document.getElementById('avatar').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || '選擇檔案';
            // 更新檔案名稱顯示
            const fileLabel = e.target.parentNode.querySelector('.form-control');
            if (fileLabel) {
                fileLabel.placeholder = fileName;
            }
        });
    </script>
@endpush
