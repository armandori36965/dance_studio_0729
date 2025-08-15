<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登入 - 舞蹈工作室管理系統</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .login-header h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 600;
        }

        .login-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-floating {
            margin-bottom: 20px;
        }

        .form-floating input {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-floating input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .quick-login-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }

        .quick-login-title {
            font-size: 1rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 15px;
            text-align: center;
        }

        .quick-login-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .btn-quick-login {
            background: #6c757d;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-size: 0.9rem;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-quick-login:hover {
            background: #5a6268;
            transform: translateY(-1px);
        }

        .btn-quick-login.admin {
            background: #dc3545;
        }

        .btn-quick-login.admin:hover {
            background: #c82333;
        }

        .btn-quick-login.teacher {
            background: #28a745;
        }

        .btn-quick-login.teacher:hover {
            background: #218838;
        }

        .btn-quick-login.student {
            background: #17a2b8;
        }

        .btn-quick-login.student:hover {
            background: #138496;
        }

        .test-accounts-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 0.85rem;
            color: #856404;
        }

        .test-accounts-info h6 {
            margin-bottom: 10px;
            font-weight: 600;
        }

        .test-accounts-info ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .test-accounts-info li {
            margin-bottom: 5px;
        }

        /* 註冊表單樣式 */
        .register-form {
            display: none;
        }

        .register-form.active {
            display: block;
        }

        .login-form.hidden {
            display: none;
        }

        .form-switch {
            margin-bottom: 20px;
        }

        .btn-switch {
            background: #6c757d;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.9rem;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-switch:hover {
            background: #5a6268;
        }

        .btn-switch.active {
            background: #667eea;
        }

        .register-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }

        .register-section h6 {
            font-size: 1rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1><i class="bi bi-music-note-beamed"></i> 舞蹈工作室</h1>
                <p>管理系統登入</p>
            </div>
            <div class="login-body">
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <!-- 表單切換按鈕 -->
                <div class="form-switch text-center">
                    <button type="button" class="btn btn-switch active" onclick="switchToLogin()">
                        <i class="bi bi-box-arrow-in-right"></i> 登入
                    </button>
                    <button type="button" class="btn btn-switch" onclick="switchToRegister()">
                        <i class="bi bi-person-plus"></i> 註冊
                    </button>
                </div>

                <!-- 登入表單 -->
                <form method="POST" action="{{ route('login.post') }}" id="loginForm" class="login-form">
                    @csrf
                    <div class="form-floating">
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email') }}" placeholder="name@example.com" required
                            autofocus>
                        <label for="email">Email 地址</label>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-floating">
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="password" name="password" placeholder="密碼" required>
                        <label for="password">密碼</label>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">記住我</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-login w-100">
                        <i class="bi bi-box-arrow-in-right"></i> 登入
                    </button>
                </form>

                <!-- 註冊表單 -->
                <form method="POST" action="{{ route('register.post') }}" id="registerForm" class="register-form">
                    @csrf
                    <div class="form-floating">
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="reg_name"
                            name="name" value="{{ old('name') }}" placeholder="姓名" required>
                        <label for="reg_name">姓名</label>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-floating">
                        <input type="email" class="form-control @error('reg_email') is-invalid @enderror"
                            id="reg_email" name="email" value="{{ old('email') }}" placeholder="name@example.com"
                            required>
                        <label for="reg_email">Email 地址</label>
                        @error('reg_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-floating">
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="reg_phone"
                            name="phone" value="{{ old('phone') }}" placeholder="手機號碼" required>
                        <label for="reg_phone">手機號碼</label>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-floating">
                        <select class="form-control @error('role') is-invalid @enderror" id="reg_role" name="role"
                            required>
                            <option value="">請選擇角色</option>
                            <option value="student">學生</option>
                            <option value="teacher">教師</option>
                        </select>
                        <label for="reg_role">角色</label>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-floating">
                        <input type="password" class="form-control @error('reg_password') is-invalid @enderror"
                            id="reg_password" name="password" placeholder="密碼" required>
                        <label for="reg_password">密碼</label>
                        @error('reg_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-floating">
                        <input type="password"
                            class="form-control @error('password_confirmation') is-invalid @enderror"
                            id="reg_password_confirmation" name="password_confirmation" placeholder="確認密碼" required>
                        <label for="reg_password_confirmation">確認密碼</label>
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-login w-100">
                        <i class="bi bi-person-plus"></i> 註冊
                    </button>
                </form>

                <!-- 快速登入區域 -->
                <div class="quick-login-section">
                    <div class="quick-login-title">
                        <i class="bi bi-lightning"></i> 快速登入（測試用）
                    </div>
                    <div class="quick-login-buttons">
                        <button type="button" class="btn btn-quick-login admin"
                            onclick="quickLogin('admin@dancestudio.com', 'password123')">
                            <i class="bi bi-person-badge"></i> 超級管理員
                        </button>
                        <button type="button" class="btn btn-quick-login teacher"
                            onclick="quickLogin('teacher@dancestudio.com', 'password123')">
                            <i class="bi bi-person-workspace"></i> 教師
                        </button>
                        <button type="button" class="btn btn-quick-login student"
                            onclick="quickLogin('student@dancestudio.com', 'password123')">
                            <i class="bi bi-person"></i> 學生
                        </button>
                    </div>
                </div>

                <!-- 測試帳號資訊 -->
                <div class="test-accounts-info">
                    <h6><i class="bi bi-info-circle"></i> 測試帳號資訊</h6>
                    <ul>
                        <li><strong>超級管理員：</strong>admin@dancestudio.com / password123</li>
                        <li><strong>教師：</strong>teacher@dancestudio.com / password123</li>
                        <li><strong>學生：</strong>student@dancestudio.com / password123</li>
                    </ul>
                </div>

                <div class="text-center mt-3">
                    <a href="#" class="text-muted text-decoration-none me-3">
                        <i class="bi bi-question-circle"></i> 忘記密碼？
                    </a>
                    <a href="#" class="text-decoration-none" onclick="showRegisterForm()">
                        <i class="bi bi-person-plus"></i> 註冊新帳號
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // 表單切換功能
        function switchToLogin() {
            document.querySelector('.login-form').classList.remove('hidden');
            document.querySelector('.register-form').classList.remove('active');
            document.querySelectorAll('.btn-switch').forEach(btn => btn.classList.remove('active'));
            document.querySelector('.btn-switch').classList.add('active');
        }

        function switchToRegister() {
            document.querySelector('.login-form').classList.add('hidden');
            document.querySelector('.register-form').classList.add('active');
            document.querySelectorAll('.btn-switch').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.btn-switch')[1].classList.add('active');
        }

        function showRegisterForm() {
            switchToRegister();
        }

        // 快速登入功能
        function quickLogin(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;

            // 直接提交表單，不顯示彈跳視窗
            document.getElementById('loginForm').submit();
        }

        // 頁面載入動畫
        document.addEventListener('DOMContentLoaded', function() {
            const card = document.querySelector('.login-card');
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';

            setTimeout(() => {
                card.style.transition = 'all 0.6s ease-out';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });

        // 登入表單提交前驗證
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            if (!email || !password) {
                e.preventDefault();
                alert('請輸入 Email 和密碼');
                return;
            }

            // 顯示簡單的載入提示
            this.querySelector('button[type="submit"]').innerHTML = '<i class="bi bi-hourglass-split"></i> 登入中...';
            this.querySelector('button[type="submit"]').disabled = true;
        });

        // 註冊表單提交前驗證
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const name = document.getElementById('reg_name').value;
            const email = document.getElementById('reg_email').value;
            const phone = document.getElementById('reg_phone').value;
            const role = document.getElementById('reg_role').value;
            const password = document.getElementById('reg_password').value;
            const passwordConfirmation = document.getElementById('reg_password_confirmation').value;

            if (!name || !email || !phone || !role || !password || !passwordConfirmation) {
                e.preventDefault();
                alert('請填寫所有必填欄位');
                return;
            }

            if (password !== passwordConfirmation) {
                e.preventDefault();
                alert('密碼確認不一致');
                return;
            }

            if (password.length < 6) {
                e.preventDefault();
                alert('密碼長度至少需要6個字元');
                return;
            }

            // 顯示簡單的載入提示
            this.querySelector('button[type="submit"]').innerHTML = '<i class="bi bi-hourglass-split"></i> 註冊中...';
            this.querySelector('button[type="submit"]').disabled = true;
        });
    </script>
</body>

</html>
