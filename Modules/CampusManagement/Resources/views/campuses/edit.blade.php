@extends('shared::layouts.admin')

@section('title', '編輯校區')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>編輯校區</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('campusmanagement.campuses.index') }}">校區管理</a>
                            </li>
                            <li class="breadcrumb-item active">編輯校區</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">校區資訊</h3>
                            </div>
                            <form id="editCampusForm" method="POST"
                                action="{{ route('campusmanagement.campuses.update', $campus->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">校區名稱 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('name') is-invalid @enderror" id="name"
                                                    name="name" value="{{ old('name', $campus->name) }}"
                                                    placeholder="請輸入校區名稱" required>
                                                @error('name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone">聯絡電話 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('phone') is-invalid @enderror" id="phone"
                                                    name="phone" value="{{ old('phone', $campus->phone) }}"
                                                    placeholder="請輸入聯絡電話" required>
                                                @error('phone')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email">電子郵件 <span class="text-danger">*</span></label>
                                                <input type="email"
                                                    class="form-control @error('email') is-invalid @enderror" id="email"
                                                    name="email" value="{{ old('email', $campus->email) }}"
                                                    placeholder="請輸入電子郵件" required>
                                                @error('email')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="address">地址 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('address') is-invalid @enderror"
                                                    id="address" name="address"
                                                    value="{{ old('address', $campus->address) }}" placeholder="請輸入完整地址"
                                                    required>
                                                @error('address')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="description">描述</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                            rows="3" placeholder="請輸入校區描述">{{ old('description', $campus->description) }}</textarea>
                                        @error('description')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>狀態</label>
                                                <div class="form-control-plaintext">
                                                    @if ($campus->status === 'active')
                                                        <span class="badge badge-success">活躍</span>
                                                    @elseif($campus->status === 'inactive')
                                                        <span class="badge badge-warning">停用</span>
                                                    @else
                                                        <span class="badge badge-danger">已刪除</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>建立時間</label>
                                                <div class="form-control-plaintext">
                                                    {{ $campus->createdAt }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> 更新校區
                                    </button>
                                    <a href="{{ route('campusmanagement.campuses.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> 返回列表
                                    </a>
                                    <a href="{{ route('campusmanagement.campuses.show', $campus->id) }}"
                                        class="btn btn-info">
                                        <i class="fas fa-eye"></i> 查看詳情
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
            // 表單提交處理
            $('#editCampusForm').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const submitBtn = form.find('button[type="submit"]');
                const originalText = submitBtn.html();

                // 顯示載入狀態
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> 更新中...');

                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // 成功提示
                            Swal.fire({
                                icon: 'success',
                                title: '成功！',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                // 跳轉到校區列表
                                window.location.href =
                                    '{{ route('campusmanagement.campuses.index') }}';
                            });
                        } else {
                            // 錯誤提示
                            Swal.fire({
                                icon: 'error',
                                title: '錯誤！',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = '發生未知錯誤';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            // 顯示驗證錯誤
                            const errors = xhr.responseJSON.errors;
                            const errorList = Object.values(errors).flat().join('\n');
                            errorMessage = errorList;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: '錯誤！',
                            text: errorMessage
                        });
                    },
                    complete: function() {
                        // 恢復按鈕狀態
                        submitBtn.prop('disabled', false).html(originalText);
                    }
                });
            });

            // 電話號碼格式化
            $('#phone').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 0) {
                    if (value.length <= 4) {
                        value = value;
                    } else if (value.length <= 7) {
                        value = value.replace(/(\d{4})(\d{0,3})/, '$1-$2');
                    } else {
                        value = value.replace(/(\d{4})(\d{3})(\d{0,4})/, '$1-$2-$3');
                    }
                }
                $(this).val(value);
            });
        });
    </script>
@endsection
