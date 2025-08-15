@extends('shared::layouts.admin')

@section('title', '新增校區')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>新增校區</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('campusmanagement.campuses.index') }}">校區管理</a>
                            </li>
                            <li class="breadcrumb-item active">新增校區</li>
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
                            <form id="createCampusForm" method="POST"
                                action="{{ route('campusmanagement.campuses.store') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">校區名稱 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" id="name"
                                                    name="name" value="{{ old('name') }}" placeholder="請輸入校區名稱"
                                                    required>
                                                @if($errors->has('name'))
                                                    <span class="invalid-feedback">{{ $errors->first('name') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone">聯絡電話 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" id="phone"
                                                    name="phone" value="{{ old('phone') }}" placeholder="請輸入聯絡電話"
                                                    required>
                                                @if($errors->has('phone'))
                                                    <span class="invalid-feedback">{{ $errors->first('phone') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email">電子郵件 <span class="text-danger">*</span></label>
                                                <input type="email"
                                                    class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email"
                                                    name="email" value="{{ old('email') }}" placeholder="請輸入電子郵件"
                                                    required>
                                                @if($errors->has('email'))
                                                    <span class="invalid-feedback">{{ $errors->first('email') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="address">地址 <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}"
                                                    id="address" name="address" value="{{ old('address') }}"
                                                    placeholder="請輸入完整地址" required>
                                                @if($errors->has('address'))
                                                    <span class="invalid-feedback">{{ $errors->first('address') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="description">描述</label>
                                        <textarea class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" id="description" name="description"
                                            rows="3" placeholder="請輸入校區描述">{{ old('description') }}</textarea>
                                        @if($errors->has('description'))
                                            <span class="invalid-feedback">{{ $errors->first('description') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> 儲存校區
                                    </button>
                                    <a href="{{ route('campusmanagement.campuses.index') }}" class="btn btn-secondary">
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
            // 表單提交處理
            $('#createCampusForm').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const submitBtn = form.find('button[type="submit"]');
                const originalText = submitBtn.html();

                // 顯示載入狀態
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> 儲存中...');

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
