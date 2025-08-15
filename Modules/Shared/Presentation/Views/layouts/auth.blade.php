<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', '登入 - 舞蹈工作室管理系統')</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/adminlte.min.css') }}">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css">

    @stack('styles')
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <!-- /.login-logo -->
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <a href="{{ route('home') }}" class="h1">
                    <img src="{{ asset('admin/assets/assets/img/AdminLTELogo.png') }}" alt="Logo"
                        class="brand-image img-circle elevation-3" style="opacity: .8; width: 50px; height: 50px;">
                    <span class="brand-text font-weight-light">舞蹈工作室</span>
                </a>
            </div>
            <div class="card-body">
                <p class="login-box-msg">請登入您的帳號</p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('admin/assets/js/adminlte.min.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>

    <script>
        // 全域 SweetAlert2 設定
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        // 成功提示函數
        function showSuccess(message) {
            Toast.fire({
                icon: 'success',
                title: message
            });
        }

        // 錯誤提示函數
        function showError(message) {
            Toast.fire({
                icon: 'error',
                title: message
            });
        }

        // 警告提示函數
        function showWarning(message) {
            Toast.fire({
                icon: 'warning',
                title: message
            });
        }

        // 資訊提示函數
        function showInfo(message) {
            Toast.fire({
                icon: 'info',
                title: message
            });
        }

        // 確認對話框函數
        function showConfirm(title, text, callback) {
            Swal.fire({
                title: title,
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '確定',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed && callback) {
                    callback();
                }
            });
        }

        // 自動隱藏警告訊息
        $(document).ready(function() {
            $('.alert').delay(5000).fadeOut();
        });

        // 登入表單提交處理
        function handleLogin(form) {
            const formData = new FormData(form);

            // 顯示載入中
            Swal.fire({
                title: '登入中...',
                text: '請稍候',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // 發送登入請求
            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: '登入成功',
                            text: '正在跳轉...',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = data.redirect || '/dashboard';
                        });
                    } else {
                        Swal.fire({
                            title: '登入失敗',
                            text: data.message || '帳號或密碼錯誤',
                            icon: 'error'
                        });
                    }
                })
                .catch(error => {
                    console.error('登入錯誤:', error);
                    Swal.fire({
                        title: '登入失敗',
                        text: '網路錯誤，請稍後再試',
                        icon: 'error'
                    });
                });

            return false;
        }
    </script>

    @stack('scripts')
</body>

</html>
